<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StartPracticeRequest;
use App\Mail\PracticeResult;
use App\Support\PracticeProgress;
use App\Support\PracticePublications;
use App\Support\PracticeScore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Cookie;
use Throwable;

class PracticeController extends Controller
{
    public function index(Request $request, PracticePublications $publications): Response
    {
        $classLevel = $request->query('class', '');
        $subject = $request->query('subject', '');
        $mode = $request->query('mode', 'chapter');
        $chapterSlug = $mode === 'chapter' ? $request->query('chapter') : null;
        abort_unless(is_string($classLevel) && is_string($subject) && in_array($mode, ['chapter', 'full'], true)
            && ($chapterSlug === null || (is_string($chapterSlug) && strlen($chapterSlug) <= 255)), 404);

        $filters = ['class' => $classLevel, 'subject' => $subject, 'mode' => $mode];

        $classes = collect();
        $subjects = collect();
        $assignments = null;
        $chapters = null;
        $chapter = null;
        $unavailable = false;
        if (filled(config('database.connections.supabase_progress.url'))) {
            try {
                $options = $publications->options();
                $classes = $options->unique('class_level');
                $subjects = $options->whereNotNull('subject_slug')->groupBy('class_level');
                $selection = $subjects->get($classLevel, collect())->firstWhere('subject_slug', '===', $subject);

                if ($selection && $mode === 'chapter') {
                    $chapterOptions = $publications->chapters($selection->subject_id);
                    if ($chapterSlug === null) {
                        $chapters = $chapterOptions->get();
                    } else {
                        $chapter = $chapterOptions->where('slug', $chapterSlug)->first();
                    }
                }

                if ($selection && ($mode === 'full' || $chapter)) {
                    $assignments = $publications->forSelection($selection->subject_id, $chapter?->id)
                        ->simplePaginate(24)->appends($filters + ['chapter' => $chapterSlug]);
                }
            } catch (Throwable $exception) {
                Log::warning('Student practice catalogue unavailable.', ['type' => $exception::class]);
                $unavailable = true;
            }
        }

        abort_if(! $unavailable && $chapterSlug !== null && ! $chapter, 404);

        return response()->view('public.practice.index', compact(
            'classes', 'classLevel', 'subjects', 'subject', 'mode', 'filters', 'chapters', 'chapter', 'assignments', 'unavailable',
        ))->header('Cache-Control', 'private, no-store');
    }

    public function retiredTest(): RedirectResponse
    {
        return to_route('practice.index');
    }

    public function published(PracticePublications $publications, int $assignment): Response
    {
        $state = $publications->find($assignment);

        return response()->view('public.practice.start', $state + ['emailAvailable' => $this->emailAvailable()])
            ->header('Cache-Control', 'private, no-store');
    }

    public function startPublished(StartPracticeRequest $request, PracticePublications $publications, int $assignment): RedirectResponse
    {
        $state = $publications->find($assignment);
        if ($request->integer('version') !== $state['version']) {
            return to_route('practice.assignments.show', $assignment)->withErrors(['version' => 'This assignment has changed. Review it before starting.']);
        }

        return $this->begin($request, $state);
    }

    /** @param array<string, mixed> $state */
    private function begin(StartPracticeRequest $request, array $state): RedirectResponse
    {
        $data = $request->validated();
        $contact = null;

        if ($data['delivery'] === 'email') {
            if (! $this->emailAvailable()) {
                throw ValidationException::withMessages(['email' => 'Email delivery is unavailable. You can start and view your score here.']);
            }

            $contact = ['name' => $data['name'], 'email' => $data['email']];
        }

        $attempt = [
            'id' => (string) Str::uuid(),
            ...$state,
            'contact' => $contact,
        ];
        $request->session()->put('practice.attempt', $attempt);

        return to_route('practice.attempt.show', $attempt['id']);
    }

    public function show(Request $request, string $attempt): Response
    {
        $state = $this->attempt($request, $attempt);
        $view = isset($state['score']) ? 'result' : 'quiz';

        return response()->view("public.practice.{$view}", ['attempt' => $state])
            ->header('Cache-Control', 'private, no-store');
    }

    public function progress(Request $request, PracticeProgress $progress): Response
    {
        $student = $progress->studentId($request);
        $browser = $progress->browserToken($request);
        $history = $progress->history($browser, $student);
        $canImport = false;
        if ($student !== null && $browser !== null && ! $history['unavailable']) {
            try {
                $canImport = $progress->hasImportableScores($browser);
            } catch (Throwable $exception) {
                Log::warning('Practice guest scores unavailable for import.', ['type' => $exception::class]);
            }
        }

        return response()->view('public.practice.progress', $history + [
            'signedIn' => $student !== null, 'googleEnabled' => $progress->googleEnabled(), 'canImport' => $canImport,
        ])
            ->header('Cache-Control', 'private, no-store')
            ->header('X-Robots-Tag', 'noindex');
    }

    public function submit(Request $request, PracticeProgress $progress, string $attempt): RedirectResponse
    {
        $state = $this->attempt($request, $attempt);
        if (isset($state['score'])) {
            return to_route('practice.attempt.show', $attempt);
        }

        $questions = $state['test']['questions'];
        $total = count($questions);
        $validated = $request->validate([
            'answers' => ['required', 'array', 'list', "size:{$total}"],
            'answers.*' => ['required', 'integer', 'between:0,3'],
        ], [
            'answers.required' => 'Choose an answer for each question.',
            'answers.size' => 'Choose an answer for each question.',
            'answers.list' => 'Choose an answer for each question.',
        ]);
        $result = PracticeScore::grade($questions, $validated['answers']);
        $contact = $state['contact'];
        unset($state['contact']);
        $state = [...$state, ...$result];
        $state['emailStatus'] = $contact === null ? 'off' : 'unconfirmed';

        $student = $progress->studentId($request);
        $browserToken = ($student === null ? $progress->browserToken($request) : null) ?? Str::random(64);
        $state['progressSaved'] = $progress->save($state, $browserToken, $student);
        $request->session()->put('practice.attempt', $state);
        $request->session()->save();

        if ($contact !== null) {
            $status = $this->sendResult($contact, ($state['className'] ?? 'Class 12').' '.$state['subjectName'], $state['test']['title'], $result['score'], $total);
            $request->session()->put('practice.attempt.emailStatus', $status);
        }

        $response = to_route('practice.attempt.show', $attempt);
        if ($state['progressSaved'] && $student === null) {
            $response->withCookie(Cookie::create(PracticeProgress::COOKIE, $browserToken, now()->addYear(), '/practice', secure: $request->isSecure()));
        }

        return $response;
    }

    /**
     * @return array{id: string, subject: string, subjectName: string, assignment?: string, test: array, contact?: array{name: string, email: string}|null, score?: int, total?: int, answers?: list<int>, emailStatus?: string, chapterScores?: array<string, array{title: string, score: int, total: int}>}
     */
    private function attempt(Request $request, string $id): array
    {
        $attempt = $request->session()->get('practice.attempt', []);
        abort_unless(($attempt['id'] ?? null) === $id, 404);

        return $attempt;
    }

    private function emailAvailable(): bool
    {
        $mailer = config('mail.default');
        $transport = config("mail.mailers.{$mailer}.transport");
        $from = config('mail.from.address');

        return config('practice.email_results')
            && in_array($transport, ['smtp', 'sendmail', 'ses', 'ses-v2', 'mailgun', 'postmark', 'resend'], true)
            && is_string($from)
            && filter_var($from, FILTER_VALIDATE_EMAIL) !== false
            && ! str_ends_with(strtolower($from), '@example.com');
    }

    /** @param array{name: string, email: string} $contact */
    private function sendResult(array $contact, string $subject, string $title, int $score, int $total): string
    {
        if (! $this->emailAvailable()) {
            return 'unconfirmed';
        }

        $limit = 'practice-result:'.hash('sha256', Str::lower($contact['email']));

        try {
            $sent = Cache::lock($limit.':lock', 120)->get(function () use ($limit, $contact, $subject, $title, $score, $total): bool {
                if (RateLimiter::tooManyAttempts($limit, 3)) {
                    return false;
                }

                RateLimiter::hit($limit, 3600);
                Mail::to($contact['email'])->send(new PracticeResult($contact['name'], $subject, $title, $score, $total));

                return true;
            });

            return $sent ? 'sent' : 'limited';
        } catch (Throwable $exception) {
            Log::warning('Practice result delivery did not complete.', ['type' => $exception::class]);

            return 'unconfirmed';
        }
    }
}
