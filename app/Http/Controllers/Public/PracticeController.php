<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StartPracticeRequest;
use App\Mail\PracticeResult;
use App\Support\PracticeCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class PracticeController extends Controller
{
    public function index(Request $request): View
    {
        $classLevel = $request->query('class', '12');
        $subject = $request->query('subject', 'biology');
        $mode = $request->query('mode', 'chapter');

        abort_unless($classLevel === '12' && is_string($subject) && in_array($mode, ['chapter', 'full'], true), 404);

        $showDifficultyLevels = $subject === 'biology' && $mode === 'full';
        $assignments = array_filter(
            PracticeCatalog::assignments($subject),
            fn (array $test): bool => $test['mode'] === $mode && isset($test['difficulty']) === $showDifficultyLevels,
        );

        return view('public.practice.index', [
            'subjects' => PracticeCatalog::SUBJECTS,
            'subject' => $subject,
            'mode' => $mode,
            'assignments' => $assignments,
        ]);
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
            'subject' => $subject,
            'subjectName' => PracticeCatalog::SUBJECTS[$subject],
            'assignment' => $assignment,
            'test' => $test,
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

    public function submit(Request $request, string $attempt): RedirectResponse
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
        $answers = array_map('intval', $validated['answers']);
        $score = 0;
        $chapterScores = [];
        foreach ($questions as $index => $question) {
            $mark = (int) ($question['answer'] === $answers[$index]);
            $score += $mark;
            if (isset($question['chapter'])) {
                $chapter = $question['chapter'];
                $slug = $chapter['slug'];
                $chapterScores[$slug] ??= ['title' => $chapter['title'], 'score' => 0, 'total' => 0];
                $chapterScores[$slug]['score'] += $mark;
                $chapterScores[$slug]['total']++;
            }
        }

        $contact = $state['contact'];
        unset($state['contact']);
        $state['answers'] = $answers;
        $state['score'] = $score;
        $state['total'] = $total;
        $state['emailStatus'] = $contact === null ? 'off' : 'unconfirmed';
        if ($chapterScores !== []) {
            $state['chapterScores'] = $chapterScores;
        }

        $request->session()->put('practice.attempt', $state);
        $request->session()->save();

        if ($contact !== null) {
            $status = $this->sendResult($contact, $state['subjectName'], $state['test']['title'], $score, $total);
            $request->session()->put('practice.attempt.emailStatus', $status);
        }

        return to_route('practice.attempt.show', $attempt);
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
