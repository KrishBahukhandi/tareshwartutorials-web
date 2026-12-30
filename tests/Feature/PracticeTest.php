<?php

use App\Mail\PracticeResult;
use App\Support\PracticeCatalog;
use Database\Seeders\ChapterNotesSeeder;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

function enablePracticeMail(): void
{
    config([
        'practice.email_results' => true,
        'mail.default' => 'smtp',
        'mail.from.address' => 'results@tareshwartutorials.com',
    ]);
}

test('class twelve practice lists chapter tests and full syllabus assignments', function (string $subject, int $chapters) {
    $assignments = PracticeCatalog::assignments($subject);
    expect($assignments)->toHaveCount($chapters + 1)
        ->and($assignments[PracticeCatalog::FULL_SYLLABUS]['questions'])->toHaveCount($chapters * 2);

    $base = route('practice.index', ['class' => 12, 'subject' => $subject]);
    $this->get($base)->assertOk()->assertCookieMissing(config('session.cookie'))
        ->assertSee('Chapter-wise')->assertSee('4 questions')
        ->assertDontSee('Full-syllabus practice test');
    $this->get($base.'&mode=full')->assertOk()->assertSee('Full-syllabus practice test')
        ->assertSee(($chapters * 2).' questions')
        ->assertSee(route('practice.tests.show', [$subject, PracticeCatalog::FULL_SYLLABUS]));
})->with([['history', 12], ['physics', 14], ['chemistry', 10], ['mathematics', 13], ['biology', 13]]);

test('the new subjects offer a free graded test spanning every chapter', function (string $subject) {
    Mail::fake();
    $this->seed(ChapterNotesSeeder::class);
    $subjectName = PracticeCatalog::SUBJECTS[$subject];
    $list = route('practice.index', ['class' => 12, 'subject' => $subject]);
    $this->get(route('notes.index', ['class' => 12, 'subject' => $subjectName]))->assertOk()->assertSee($list);

    $assignments = PracticeCatalog::assignments($subject);
    $full = $assignments[PracticeCatalog::FULL_SYLLABUS];
    unset($assignments[PracticeCatalog::FULL_SYLLABUS]);
    $expected = [];
    foreach ($assignments as $slug => $chapter) {
        expect($chapter['questions'])->toHaveCount(4);
        array_push($expected, ...array_slice($chapter['questions'], 0, 2));
        $this->get(route('practice.tests.show', [$subject, $slug]))->assertOk()
            ->assertSee($chapter['title'])->assertDontSee('Result email');
    }
    expect($full['questions'])->toBe($expected);

    $start = $this->post(route('practice.tests.start', [$subject, PracticeCatalog::FULL_SYLLABUS]), ['delivery' => 'screen'])
        ->assertRedirect();
    $attempt = session('practice.attempt.id');
    $this->get($start->headers->get('Location'))->assertOk()->assertSee('26 questions')
        ->assertSee($expected[25]['prompt'])->assertDontSee($expected[25]['explanation']);
    $this->post(route('practice.attempt.submit', $attempt), ['answers' => array_column($expected, 'answer')])
        ->assertRedirect(route('practice.attempt.show', $attempt));
    $this->get(route('practice.attempt.show', $attempt))->assertOk()->assertSee('26 of 26')->assertSee('Answer review');
    Mail::assertNothingSent();
})->with(['mathematics', 'biology']);

test('practice rejects unavailable classes subjects and assignments', function () {
    $this->get('/practice?class=11')->assertNotFound();
    $this->get('/practice?subject[]=physics')->assertNotFound();
    $this->get('/practice?mode=unsupported')->assertNotFound();
    $this->get(route('practice.tests.show', ['physics', 'missing']))->assertNotFound();
});

test('practice can be completed without name or email and scores answers privately', function () {
    Mail::fake();
    $subject = 'physics';
    $assignment = array_key_first(PracticeCatalog::assignments($subject));
    $questions = PracticeCatalog::assignments($subject)[$assignment]['questions'];
    $answers = array_column($questions, 'answer');
    $answers[1] = ($answers[1] + 1) % 4;

    $this->get(route('practice.tests.show', [$subject, $assignment]))->assertOk()
        ->assertSee('Test overview')->assertSee('Total marks')->assertSee('Start test')->assertDontSee('Result email');

    $start = $this->post(route('practice.tests.start', [$subject, $assignment]), [
        'delivery' => 'screen', 'name' => 'Ignored', 'email' => 'ignored@example.test',
    ])->assertRedirect();
    $state = session('practice.attempt');
    expect($state['contact'])->toBeNull();

    $this->get($start->headers->get('Location'))->assertOk()
        ->assertSee($questions[0]['prompt'])
        ->assertSee('Question navigator')
        ->assertSee('Review your choices')
        ->assertSee('type="submit" class="button">Submit test', false)
        ->assertDontSee($questions[0]['explanation']);
    $submit = route('practice.attempt.submit', $state['id']);
    $this->post($submit, ['answers' => [0, 1]])->assertSessionHasErrors('answers');
    $this->post($submit, ['answers' => [5, 0, 0, 0]])->assertSessionHasErrors('answers.0');
    $this->post($submit, ['answers' => $answers])->assertRedirect(route('practice.attempt.show', $state['id']))
        ->assertSessionMissing('practice.attempt.contact');
    $this->get(route('practice.attempt.show', $state['id']))->assertOk()
        ->assertSee('3 of 4')->assertSee('Incorrect')->assertSee($questions[1]['explanation'])
        ->assertSee('Missed (1)')
        ->assertSee(route('practice.tests.show', [$subject, $assignment]))
        ->assertHeader('Cache-Control', 'no-store, private');
    $this->get(route('practice.attempt.show', (string) Str::uuid()))->assertNotFound();
    Mail::assertNothingSent();
});

test('adult email opt-in sends a single result and discards the contact details', function () {
    enablePracticeMail();
    Mail::fake();
    $subject = 'chemistry';
    $assignment = PracticeCatalog::FULL_SYLLABUS;
    $answers = array_column(PracticeCatalog::assignments($subject)[$assignment]['questions'], 'answer');
    $url = route('practice.tests.start', [$subject, $assignment]);
    $contact = ['delivery' => 'email', 'name' => 'Asha', 'email' => 'asha@example.test'];

    $this->get(route('practice.tests.show', [$subject, $assignment]))->assertOk()->assertSee('Result email');
    $this->post($url, $contact)->assertSessionHasErrors('adult_recipient');
    $this->post($url, [...$contact, 'adult_recipient' => 'yes'])->assertRedirect();
    $attempt = session('practice.attempt.id');
    $submit = route('practice.attempt.submit', $attempt);

    $this->post($submit, ['answers' => $answers])->assertRedirect()
        ->assertSessionMissing('practice.attempt.contact');
    $this->post($submit, ['answers' => $answers])->assertRedirect();
    Mail::assertSent(PracticeResult::class, 1);
    Mail::assertSent(PracticeResult::class, function (PracticeResult $mail): bool {
        return $mail->hasTo('asha@example.test') && $mail->score === 20 && $mail->total === 20;
    });
    $this->get(route('practice.attempt.show', $attempt))->assertOk()->assertSee('We sent a copy')
        ->assertDontSee('asha@example.test');
});

test('configured recipient limits preserve the on-screen result', function () {
    enablePracticeMail();
    Mail::fake();
    $subject = 'history';
    $assignment = array_key_first(PracticeCatalog::assignments($subject));
    $email = 'parent@example.test';
    $key = 'practice-result:'.hash('sha256', $email);
    for ($sent = 0; $sent < 3; $sent++) {
        RateLimiter::hit($key, 3600);
    }
    $this->post(route('practice.tests.start', [$subject, $assignment]), [
        'delivery' => 'email', 'name' => 'Asha', 'email' => $email, 'adult_recipient' => 'yes',
    ]);
    $attempt = session('practice.attempt.id');
    $answers = array_column(PracticeCatalog::assignments($subject)[$assignment]['questions'], 'answer');
    $this->post(route('practice.attempt.submit', $attempt), ['answers' => $answers])->assertRedirect();
    $this->get(route('practice.attempt.show', $attempt))->assertOk()->assertSee('4 of 4')
        ->assertSee('Your score and answer review are available here.');
    Mail::assertNothingSent();
});

test('the log transport never accepts a practice email request', function () {
    config(['practice.email_results' => true, 'mail.default' => 'log']);
    Mail::fake();
    $subject = 'history';
    $assignment = array_key_first(PracticeCatalog::assignments($subject));
    $this->post(route('practice.tests.start', [$subject, $assignment]), [
        'delivery' => 'email', 'name' => 'Asha', 'email' => 'asha@example.test', 'adult_recipient' => 'yes',
    ])->assertSessionHasErrors('email')->assertSessionMissing('practice.attempt');
    Mail::assertNothingSent();
});
