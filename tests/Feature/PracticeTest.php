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
    $assignments = array_filter(PracticeCatalog::assignments($subject), fn (array $test): bool => ! isset($test['difficulty']));
    expect($assignments)->toHaveCount($chapters + 1)
        ->and($assignments[PracticeCatalog::FULL_SYLLABUS]['questions'])->toHaveCount($chapters * 2);

    $base = route('practice.index', ['class' => 12, 'subject' => $subject]);
    $this->get($base)->assertOk()->assertCookieMissing(config('session.cookie'))
        ->assertSee('Chapter-wise')->assertSee($subject === 'biology' ? 'Six questions in each free assignment' : '4 questions')
        ->assertDontSee('Full-syllabus practice test');
    $fullList = $this->get($base.'&mode=full')->assertOk();
    if ($subject === 'biology') {
        $fullList->assertSee('Choose your difficulty')->assertSee('39 questions')
            ->assertSee('13 chapters')->assertDontSee(route('practice.tests.show', [$subject, PracticeCatalog::FULL_SYLLABUS]).'"', false);
        foreach (array_keys(PracticeCatalog::DIFFICULTIES) as $difficulty) {
            $fullList->assertSee(route('practice.tests.show', [$subject, PracticeCatalog::FULL_SYLLABUS.'-'.$difficulty]));
        }
    } else {
        $fullList->assertSee('Full-syllabus practice test')->assertSee(($chapters * 2).' questions')
            ->assertSee(route('practice.tests.show', [$subject, PracticeCatalog::FULL_SYLLABUS]));
    }
})->with([
    ['history', 12], ['physics', 14], ['chemistry', 10], ['mathematics', 13], ['biology', 13],
    ['business-studies', 12], ['economics', 14], ['political-science', 15], ['geography', 17],
    ['english', 25], ['hindi', 30],
]);

test('a free full-syllabus test grades a selection from every chapter', function (string $subject, int $chapters) {
    Mail::fake();
    $this->seed(ChapterNotesSeeder::class);
    $subjectName = PracticeCatalog::SUBJECTS[$subject];
    $list = route('practice.index', ['class' => 12, 'subject' => $subject]);
    $this->get(route('notes.index', ['class' => 12, 'subject' => $subjectName]))->assertOk()->assertSee($list);

    $assignments = array_filter(PracticeCatalog::assignments($subject), fn (array $test): bool => ! isset($test['difficulty']));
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
    $questionCount = $chapters * 2;

    $start = $this->post(route('practice.tests.start', [$subject, PracticeCatalog::FULL_SYLLABUS]), ['delivery' => 'screen'])
        ->assertRedirect();
    $attempt = session('practice.attempt.id');
    $last = end($expected);
    $this->get($start->headers->get('Location'))->assertOk()->assertSee($questionCount.' questions')
        ->assertSee($last['prompt'])->assertDontSee($last['explanation']);
    $this->post(route('practice.attempt.submit', $attempt), ['answers' => array_column($expected, 'answer')])
        ->assertRedirect(route('practice.attempt.show', $attempt));
    $this->get(route('practice.attempt.show', $attempt))->assertOk()
        ->assertSee("{$questionCount} of {$questionCount}")->assertSee('Answer review');
    Mail::assertNothingSent();
})->with([
    ['mathematics', 13], ['biology', 13], ['business-studies', 12], ['economics', 14],
    ['political-science', 15], ['geography', 17], ['english', 25], ['hindi', 30],
]);

test('Biology chapter practice offers three six-question assignments per prescribed chapter', function () {
    $assignments = PracticeCatalog::assignments('biology');
    $chapterAssignments = array_filter($assignments, fn (array $test): bool => $test['mode'] === 'chapter');
    $chapterTests = array_filter($chapterAssignments, fn (array $test): bool => ! isset($test['difficulty']));
    $levels = array_keys(PracticeCatalog::DIFFICULTIES);
    $chooser = $this->get(route('practice.index'))->assertOk()
        ->assertSee('Class 12 Biology practice')->assertSee('Biology chapter assignments')
        ->assertSee('Genetics and Evolution')->assertSee('Ecology and Environment')
        ->assertDontSee('Environmental Issues');

    expect($chapterTests)->toHaveCount(13)->and($chapterAssignments)->toHaveCount(52);
    $prompts = [];
    foreach ($chapterTests as $chapterSlug => $chapter) {
        foreach ($levels as $level) {
            $assignment = $chapterSlug.'-'.$level;
            $startUrl = route('practice.tests.show', ['biology', $assignment]);
            $chooser->assertSee($startUrl);
            $this->get($startUrl)->assertOk()->assertSee($chapter['title'])
                ->assertSee(ucfirst($level).' assignment')->assertDontSee('Result email');

            expect($assignments[$assignment]['questions'])->toHaveCount(6);
            foreach ($assignments[$assignment]['questions'] as $question) {
                expect(array_unique($question['options']))->toHaveCount(4)
                    ->and($question['options'])->toHaveKey($question['answer'])
                    ->and($question['explanation'])->not->toBeEmpty();
                $prompts[] = $question['prompt'];
            }
        }
    }
    expect(array_unique($prompts))->toHaveCount(234);

    $this->get(route('practice.tests.show', ['biology', 'ecosystem-expert']))->assertNotFound();
});

test('a Biology full-syllabus difficulty covers every chapter and reports chapter scores', function (string $level, ?string $nextLevel) {
    Mail::fake();
    $subject = 'biology';
    $assignment = PracticeCatalog::FULL_SYLLABUS.'-'.$level;
    $assignments = PracticeCatalog::assignments($subject);
    $chapters = array_filter($assignments, fn (array $test): bool => $test['mode'] === 'chapter' && ! isset($test['difficulty']));
    $questions = $assignments[$assignment]['questions'];

    expect($assignments[$assignment]['chapter_count'])->toBe(13)->and($questions)->toHaveCount(39);
    foreach (array_chunk($questions, 3) as $index => $group) {
        $slug = array_keys($chapters)[$index];
        expect(array_column($group, 'chapter'))->toBe(array_fill(0, 3, ['slug' => $slug, 'title' => $chapters[$slug]['title']]))
            ->and(array_column($group, 'prompt'))->toBe(array_slice(array_column($assignments[$slug.'-'.$level]['questions'], 'prompt'), 0, 3));
    }

    $this->get(route('practice.tests.show', [$subject, $assignment]))->assertOk()
        ->assertSee(ucfirst($level).' · Full syllabus')->assertSee('Covers all 13 theory chapters')
        ->assertDontSee('Result email');
    $start = $this->post(route('practice.tests.start', [$subject, $assignment]), ['delivery' => 'screen'])
        ->assertRedirect()->assertSessionHas('practice.attempt.test.questions', $questions);
    $attempt = session('practice.attempt.id');
    $resultUrl = route('practice.attempt.show', $attempt);
    $this->get($start->headers->get('Location'))->assertOk()
        ->assertSee('39 questions')->assertSee($questions[38]['prompt'])->assertDontSee($questions[38]['explanation']);

    $answers = array_column($questions, 'answer');
    foreach ([0, 37, 38] as $index) {
        $answers[$index] = ($answers[$index] + 1) % 4;
    }
    $this->post(route('practice.attempt.submit', $attempt), ['answers' => $answers])->assertRedirect($resultUrl)
        ->assertSessionHas('practice.attempt.chapterScores', function (array $scores) {
            expect($scores)->toHaveCount(13)
                ->and(array_sum(array_column($scores, 'score')))->toBe(36)
                ->and($scores['sexual-reproduction-in-flowering-plants']['score'])->toBe(2)
                ->and($scores['biodiversity-and-its-conservation'])->toMatchArray(['score' => 1, 'total' => 3]);

            return true;
        });
    $result = $this->get($resultUrl)->assertOk()->assertSee('36 of 39')->assertSee('Score by chapter')
        ->assertSee($questions[38]['explanation'])->assertSee(route('practice.index', ['subject' => $subject, 'mode' => 'full']))
        ->assertSee(route('practice.tests.show', [$subject, 'biodiversity-and-its-conservation-'.$level]));
    if ($nextLevel) {
        $result->assertSee(route('practice.tests.show', [$subject, PracticeCatalog::FULL_SYLLABUS.'-'.$nextLevel]));
    } else {
        $result->assertDontSee('Try Hard next')->assertDontSee('Try Medium next');
    }
    Mail::assertNothingSent();
})->with([['easy', 'medium'], ['medium', 'hard'], ['hard', null]]);

test('each Biology difficulty uses its own questions and offers the next level after grading', function (string $level, ?string $nextLevel) {
    Mail::fake();
    $chapter = 'principles-of-inheritance-and-variation';
    $assignment = $chapter.'-'.$level;
    $questions = PracticeCatalog::assignments('biology')[$assignment]['questions'];
    $this->post(route('practice.tests.start', ['biology', $assignment]), ['delivery' => 'screen'])
        ->assertRedirect()->assertSessionHas('practice.attempt.test.questions', $questions);
    $attempt = session('practice.attempt.id');
    $resultUrl = route('practice.attempt.show', $attempt);
    $quiz = $this->get($resultUrl)->assertOk()->assertSee(ucfirst($level))->assertSee('6 questions')
        ->assertSee($questions[0]['prompt'])->assertDontSee($questions[0]['explanation']);
    if (isset($questions[0]['passage'])) {
        $quiz->assertSee($questions[0]['passage']);
    }

    $answers = array_column($questions, 'answer');
    $answers[0] = ($answers[0] + 1) % 4;
    $this->post(route('practice.attempt.submit', $attempt), ['answers' => $answers])->assertRedirect($resultUrl);
    $result = $this->get($resultUrl)->assertOk()->assertSee('5 of 6')->assertSee($questions[0]['explanation'])
        ->assertSee(route('notes.show', 184));
    if ($nextLevel) {
        $result->assertSee('Try '.ucfirst($nextLevel).' next')
            ->assertSee(route('practice.tests.show', ['biology', $chapter.'-'.$nextLevel]));
    } else {
        $result->assertDontSee('Try Hard next')->assertDontSee('Try Medium next');
    }
    Mail::assertNothingSent();
})->with([['easy', 'medium'], ['medium', 'hard'], ['hard', null]]);

test('reading quizzes show the passage during the test and in the answer review', function (string $subject, string $assignment, string $language, string $summary, int $noteId) {
    $questions = PracticeCatalog::assignments($subject)[$assignment]['questions'];
    $passageOpening = Str::before($questions[0]['passage'], "\n");
    $this->get(route('practice.tests.show', [$subject, $assignment]))->assertOk()
        ->assertSee(route('notes.show', $noteId));

    $this->post(route('practice.tests.start', [$subject, $assignment]), ['delivery' => 'screen'])->assertRedirect();
    $attempt = session('practice.attempt.id');
    $this->get(route('practice.attempt.show', $attempt))->assertOk()
        ->assertSee('lang="'.$language.'"', false)->assertSee($summary)->assertSee($passageOpening)
        ->assertDontSee($questions[0]['explanation']);

    $this->post(route('practice.attempt.submit', $attempt), ['answers' => array_column($questions, 'answer')])->assertRedirect();
    $this->get(route('practice.attempt.show', $attempt))->assertOk()
        ->assertSee('4 of 4')->assertSee($passageOpening)->assertSee($questions[0]['explanation']);
})->with([
    ['english', 'case-based-reading', 'en', 'Reading passage', 228],
    ['hindi', 'unseen-poetry', 'hi', 'अपठित पाठ', 239],
]);

test('geography keeps identically named chapters from its two books separate', function () {
    $assignments = PracticeCatalog::assignments('geography');
    $world = $assignments['international-trade-world'];
    $india = $assignments['international-trade-india'];
    expect($world['questions'])->not->toBe($india['questions']);

    $this->get(route('practice.tests.show', ['geography', 'international-trade-world']))->assertOk()
        ->assertSee('International Trade (World)')->assertSee('Fundamentals of Human Geography');
    $this->get(route('practice.tests.show', ['geography', 'international-trade-india']))->assertOk()
        ->assertSee('International Trade (India)')->assertSee('India: People and Economy');
});

test('accountancy keeps the Part B syllabus options separate for full tests', function () {
    $assignments = PracticeCatalog::assignments('accountancy');
    $chapters = array_filter($assignments, fn (array $test): bool => $test['mode'] === 'chapter');
    $fullTests = array_filter($assignments, fn (array $test): bool => $test['mode'] === 'full');
    $options = [
        'full-syllabus-financial-statements' => ['Financial Statement Analysis', 24],
        'full-syllabus-computerised-accounting' => ['Computerised Accounting', 22],
    ];
    expect($chapters)->toHaveCount(15)->and(array_keys($fullTests))->toBe(array_keys($options));
    $list = route('practice.index', ['class' => 12, 'subject' => 'accountancy']);
    $this->get($list)->assertOk()->assertSee('Part A')->assertDontSee('Full-syllabus practice test');
    $this->get($list.'&mode=full')->assertOk()->assertSee('Accountancy full-syllabus tests')
        ->assertSee('Financial Statement Analysis')->assertSee('Computerised Accounting');

    Mail::fake();
    foreach ($options as $slug => [$section, $questionCount]) {
        $questions = [];
        foreach ($chapters as $chapter) {
            if (in_array($chapter['section'], ['Part A', $section], true)) {
                array_push($questions, ...array_slice($chapter['questions'], 0, 2));
            }
        }

        expect($fullTests[$slug]['questions'])->toBe($questions)->toHaveCount($questionCount);
        $this->get(route('practice.tests.show', ['accountancy', $slug]))->assertOk()
            ->assertSee($section)->assertSee(route('practice.index', ['subject' => 'accountancy', 'mode' => 'full']))
            ->assertDontSee('Result email');
        $this->post(route('practice.tests.start', ['accountancy', $slug]), ['delivery' => 'screen'])->assertRedirect();
        $attempt = session('practice.attempt.id');
        $this->post(route('practice.attempt.submit', $attempt), ['answers' => array_column($questions, 'answer')])->assertRedirect();
        $this->get(route('practice.attempt.show', $attempt))->assertOk()->assertSee("{$questionCount} of {$questionCount}");
    }
    Mail::assertNothingSent();
});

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
