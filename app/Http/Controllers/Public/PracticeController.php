<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StartPracticeRequest;
use App\Mail\PracticeResult;
use App\Support\PracticeCatalog;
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
        $classLevel = $request->query('class', '12');
        $mode = $request->query('mode', 'chapter');
        abort_unless(is_string($classLevel) && in_array($mode, ['chapter', 'full'], true), 404);

        $catalog = $publications->catalog();
        $classes = ['12' => 'Class 12'];
        foreach ($catalog as $entry) {
            $classes[PracticePublications::classLevel($entry->class_slug)] = $entry->school_class;
        }
        abort_unless(isset($classes[$classLevel]), 404);
        $forClass = $catalog->filter(fn (object $row): bool => PracticePublications::classLevel($row->class_slug) === $classLevel);
        $bundled = $classLevel === '12' ? PracticeCatalog::SUBJECTS : [];
        $subjects = $bundled + $forClass->pluck('subject', 'subject_slug')->all();
        $subject = $request->query('subject', $classLevel === '12' ? 'biology' : (string) array_key_first($subjects));
        abort_unless(is_string($subject) && isset($subjects[$subject]), 404);

        $showDifficultyLevels = $subject === 'biology' && $mode === 'full';
        $assignments = ! isset($bundled[$subject]) ? [] : array_filter(
            PracticeCatalog::assignments($subject),
            fn (array $test): bool => $test['mode'] === $mode && isset($test['difficulty']) === $showDifficultyLevels,
        );
        $published = $forClass->whereStrict('subject_slug', $subject)
            ->filter(fn (object $row): bool => ($row->chapter === null) === ($mode === 'full'));

        return response()->view('public.practice.index', compact(
            'classes', 'classLevel', 'subjects', 'subject', 'mode', 'assignments', 'published',
        ))->header('Cache-Control', 'private, no-store');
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

    public function test(string $subject, string $assignment): Response
    {
        $test = PracticeCatalog::assignments($subject)[$assignment] ?? abort(404);

        return response()->view('public.practice.start', [
            'subject' => $subject,
            'subjectName' => PracticeCatalog::SUBJECTS[$subject],
            'assignment' => $assignment,
            'test' => $test,
            'emailAvailable' => $this->emailAvailable(),
        ])->header('Cache-Control', 'private, no-store');
    }

    public function start(StartPracticeRequest $request, string $subject, string $assignment): RedirectResponse
    {
        $test = PracticeCatalog::assignments($subject)[$assignment] ?? abort(404);

        return $this->begin($request, [
            'subject' => $subject, 'subjectName' => PracticeCatalog::SUBJECTS[$subject],
            'assignment' => $assignment, 'test' => $test,
        ]);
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
        return response()->view('public.practice.progress', $progress->history($progress->browserToken($request)))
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

        $browserToken = $progress->browserToken($request) ?? Str::random(64);
        $state['progressSaved'] = $progress->save($state, $browserToken);
        $request->session()->put('practice.attempt', $state);
        $request->session()->save();

        if ($contact !== null) {
            $status = $this->sendResult($contact, $state['subjectName'], $state['test']['title'], $result['score'], $total);
            $request->session()->put('practice.attempt.emailStatus', $status);
        }

        $response = to_route('practice.attempt.show', $attempt);
        if ($state['progressSaved']) {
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
