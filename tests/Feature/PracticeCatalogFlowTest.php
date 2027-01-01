<?php

use Illuminate\Support\Facades\DB;

test('student filters show admin-created classes and subjects and only the matching published tests', function () {
    setUpPracticeAdminDatabase();
    $db = DB::connection('supabase_progress');
    $db->table('admins')->insert(['email' => 'owner@example.test', 'active' => true]);
    $headers = ['Cf-Access-Jwt-Assertion' => practiceAdminToken()];
    $admin = 'https://'.config('practice.admin_host');
    $catalog = $admin.'/catalog';
    $practice = 'https://app.tareshwartutorials.com/practice';

    $this->get($practice)->assertOk()->assertSee('No practice classes are available yet.')
        ->assertDontSee('Biology')->assertDontSee('Physics');
    $this->post($catalog, ['label' => 'Class 10'], $headers)->assertRedirect();
    $this->post($catalog, ['label' => 'Class 12'], $headers)->assertRedirect();
    $class = $db->table('classes')->where('slug', 'class-12')->value('id');
    $subjects = $catalog.'/classes/'.$class.'/subjects';
    $this->post($subjects, ['label' => 'Biology'], $headers)->assertRedirect();
    $subject = $db->table('subjects')->value('id');
    $this->post($subjects.'/'.$subject.'/chapters', ['label' => 'Ecology', 'number' => 1], $headers)->assertRedirect();
    $chapter = $db->table('chapters')->value('id');

    $this->get($practice)->assertOk()->assertSeeInOrder(['Choose class', 'Class 10', 'Class 12', 'Choose subject', 'Biology', 'Test type', 'Show tests'])
        ->assertSee('data-class="12"', false)->assertDontSee('Physics');
    $filter = $practice.'?class=12&subject=biology';
    $this->get($filter)->assertOk()->assertSee('No assignments have been published for this selection.');

    foreach (['chapter' => 'Ecology check', 'full' => 'Biology review'] as $mode => $title) {
        $this->post($admin.'/assignments', [
            'class_id' => $class, 'subject_id' => $subject, 'chapter_id' => $mode === 'chapter' ? $chapter : null,
            'scope' => $mode, 'source' => 'manual', 'difficulty' => 'easy', 'title' => $title,
        ], $headers)->assertRedirect();
        $id = $db->table('assignments')->where('title', $title)->value('id');
        $draft = $admin.'/assignments/'.$id;
        $this->post($draft.'/questions', [
            'prompt' => 'Which term describes interactions among organisms and their environment?',
            'options' => ['A' => 'Ecology', 'B' => 'Anatomy', 'C' => 'Taxonomy', 'D' => 'Genetics'],
            'correct_option' => 'A', 'reasoning' => 'Ecology studies these interactions.',
            'chapter_id' => $chapter,
        ], $headers)->assertRedirect();
        $this->get($filter.'&mode='.$mode)->assertOk()->assertDontSee($title);
        $revision = $this->get($draft, $headers)->assertOk()->viewData('revision');
        $this->post($draft.'/publish', compact('revision'), $headers)->assertRedirect();
        $this->get($filter.'&mode='.$mode)->assertOk()->assertSee($title)
            ->assertSee('/practice/assignments/'.$id)->assertDontSee('Ecology studies these interactions.');
    }

    $this->get($filter)->assertSee('Ecology check')->assertDontSee('Biology review');
    $this->get($filter.'&mode=full')->assertSee('Biology review')->assertDontSee('Ecology check');
    $this->get($practice.'?class=10&subject=biology')->assertOk()->assertDontSee('Ecology check');
    $this->post($admin.'/assignments/1/unpublish', ['version' => 2], $headers)->assertRedirect();
    $this->get($filter)->assertOk()->assertDontSee('Ecology check');
    $this->get($practice.'/assignments/1')->assertNotFound();
});

test('assignment and chapter admin pages fetch metadata with fewer database round trips', function () {
    setUpPracticeAdminDatabase();
    $db = DB::connection('supabase_progress');
    $db->table('admins')->insert(['email' => 'owner@example.test', 'active' => true]);
    $headers = ['Cf-Access-Jwt-Assertion' => practiceAdminToken()];
    $admin = 'https://'.config('practice.admin_host');
    $class = $db->table('classes')->insertGetId(['name' => 'Class 12', 'slug' => 'class-12']);
    $subject = $db->table('subjects')->insertGetId(['class_id' => $class, 'name' => 'Biology', 'slug' => 'biology']);
    $this->get($admin, $headers)->assertOk();
    $db->enableQueryLog();

    $this->get($admin.'/assignments', $headers)->assertOk();
    expect($db->getQueryLog())->toHaveCount(4);
    $db->flushQueryLog();

    $this->get($admin.'/catalog/classes/'.$class.'/subjects/'.$subject.'/chapters', $headers)->assertOk();
    expect($db->getQueryLog())->toHaveCount(3);
});
