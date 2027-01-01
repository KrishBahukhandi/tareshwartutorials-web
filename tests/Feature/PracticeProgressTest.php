<?php

use App\Support\PracticeAssignmentAdmin;
use App\Support\PracticeProgress;
use Illuminate\Support\Facades\DB;
use Tests\Support\PracticeBiologySeeder;

beforeEach(function () {
    setUpPracticeAdminDatabase();
    $this->seed(PracticeBiologySeeder::class);
    $this->db = DB::connection('supabase_progress');
    $this->adminId = $this->db->table('admins')->insertGetId(['email' => 'owner@example.test', 'active' => true]);
    $this->headers = ['Cf-Access-Jwt-Assertion' => practiceAdminToken()];
    $this->origin = 'https://app.tareshwartutorials.com';
    $this->history = $this->origin.'/practice/progress';
    $this->dashboard = 'https://'.config('practice.admin_host').'/results';
});

test('a published Biology score survives the session and stays private to the same browser', function () {
    [$this->start, $this->test] = publishPracticeFixture('biology', 'ecosystem-hard');
    $this->get($this->history)->assertOk()->assertSee('Your first score')->assertHeaderContains('Cache-Control', 'no-store');
    $this->post($this->start, ['delivery' => 'screen', 'version' => 2])->assertRedirect();
    $attempt = $this->origin.'/practice/attempts/'.session('practice.attempt.id');
    $this->post($attempt, ['answers' => [0]])->assertSessionHasErrors('answers');
    expect($this->db->table('practice_results')->count())->toBe(0);
    $answers = array_column($this->test['questions'], 'answer');
    $submission = $this->post($attempt, compact('answers'))->assertRedirect($attempt)->assertCookie(PracticeProgress::COOKIE);
    $cookie = $submission->getCookie(PracticeProgress::COOKIE, false);
    expect($cookie->getDomain())->toBeNull()->and($cookie->getPath())->toBe('/practice')
        ->and($cookie->isHttpOnly())->toBeTrue()->and($cookie->isSecure())->toBeTrue();

    $this->post($attempt, compact('answers'))->assertRedirect($attempt);
    $this->get($attempt)->assertOk()->assertSee('View my saved progress');
    $row = $this->db->table('practice_results')->sole();
    expect($row->subject_name)->toBe('Biology')->and((int) $row->score)->toBe(count($answers));
    expect(array_keys((array) $row))->not->toContain('email', 'name', 'ip_address', 'answers');
    $this->app['session']->flush();
    $this->get($attempt)->assertNotFound();
    $this->get($this->history)->assertOk()->assertDontSee($this->test['title']);
    $this->withUnencryptedCookie(PracticeProgress::COOKIE, 'invalid')->get($this->history)->assertOk()->assertDontSee($this->test['title']);
    $this->withUnencryptedCookie(PracticeProgress::COOKIE, $cookie->getValue())->get($this->history)
        ->assertOk()->assertSee($this->test['title'])->assertSee('100%')->assertHeaderContains('Cache-Control', 'no-store');

    $this->post($this->start, ['delivery' => 'screen', 'version' => 2])->assertRedirect();
    $second = $this->origin.'/practice/attempts/'.session('practice.attempt.id');
    $incorrect = array_map(fn (int $answer): int => ($answer + 1) % 4, $answers);
    $this->post($second, ['answers' => $incorrect])->assertRedirect();
    $this->get($this->history)->assertOk()->assertSee('50%')->assertSee('100%');
    expect($this->db->table('practice_results')->distinct()->count('browser_hash'))->toBe(1);

    $this->get($this->dashboard)->assertNotFound();
    $this->get($this->origin.'/results', $this->headers)->assertNotFound();
    $this->get($this->dashboard, $this->headers)->assertOk()->assertSee($this->test['title'])
        ->assertSee('50% average')->assertSee('2 completions')->assertDontSee($row->browser_hash)->assertHeaderContains('Cache-Control', 'no-store');
    $this->get($this->dashboard.'?subject=physics', $this->headers)->assertOk()->assertDontSee($this->test['title']);
});

test('published Biology scores are attributed to the version taken and preview contributes no results', function () {
    $biology = $this->db->table('subjects')->sole();
    $chapter = $this->db->table('chapters')->where('number', 1)->value('id');
    $admin = 'https://'.config('practice.admin_host').'/assignments';
    $this->post($admin, [
        'source' => 'manual', 'title' => 'Pollination review', 'scope' => 'chapter', 'difficulty' => 'easy',
        'class_id' => $biology->class_id, 'subject_id' => $biology->id, 'chapter_id' => $chapter,
    ], $this->headers)->assertRedirect();
    $draft = $admin.'/1';
    $this->post($draft.'/questions', [
        'prompt' => 'Where does pollen land?',
        'options' => ['A' => 'Ovary', 'B' => 'Stigma', 'C' => 'Anther', 'D' => 'Style'],
        'correct_option' => 'B', 'reasoning' => 'The stigma receives pollen.',
    ], $this->headers)->assertRedirect();
    $preview = $this->get($draft.'/preview', $this->headers)->assertOk();
    $this->post($draft.'/preview', ['preview_id' => $preview->viewData('attempt')['id'], 'answers' => [1]], $this->headers)
        ->assertOk()->assertSee('1 of 1')->assertDontSee('View my saved progress');
    expect($this->db->table('practice_results')->count())->toBe(0);

    $assignment = app(PracticeAssignmentAdmin::class);
    $assignment->publish(1, $assignment->detail(1)['revision'], $this->adminId);
    $link = $this->origin.'/practice/assignments/1';
    $this->post($link, ['delivery' => 'screen', 'version' => 2])->assertRedirect();
    $attempt = $this->origin.'/practice/attempts/'.session('practice.attempt.id');
    $assignment->unpublish(1, 2, $this->adminId);
    $this->post($attempt, ['answers' => [1]])->assertRedirect($attempt);
    $this->assertDatabaseHas('practice_results', [
        'assignment_id' => 1, 'assignment_version' => 2, 'subject_slug' => 'biology', 'score' => 1, 'total' => 1,
    ], 'supabase_progress');
    $this->get($this->dashboard, $this->headers)->assertOk()->assertSee('Pollination review')->assertSee('Version 2');
});

test('a results database outage still lets a student finish and review a Biology test', function () {
    [$this->start, $this->test] = publishPracticeFixture('biology', 'ecosystem-hard');
    $this->post($this->start, ['delivery' => 'screen', 'version' => 2])->assertRedirect();
    config(['database.connections.supabase_progress.url' => null]);
    $attempt = $this->origin.'/practice/attempts/'.session('practice.attempt.id');
    $this->post($attempt, ['answers' => array_column($this->test['questions'], 'answer')])
        ->assertRedirect($attempt)->assertCookieMissing(PracticeProgress::COOKIE);
    $this->get($attempt)->assertOk()->assertSee('Saving to your history is temporarily unavailable');
});
