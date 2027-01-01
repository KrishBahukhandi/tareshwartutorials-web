<?php

use Illuminate\Support\Facades\DB;

test('student filters list database chapters first and show only the selected chapter’s published tests', function () {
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
    $chapter = $db->table('chapters')->where('slug', 'ecology')->value('id');
    $this->post($subjects.'/'.$subject.'/chapters', ['label' => 'Genetics', 'number' => 3], $headers)->assertRedirect();
    $genetics = $db->table('chapters')->where('slug', 'genetics')->value('id');
    $this->post($subjects.'/'.$subject.'/chapters', ['label' => 'Evolution', 'number' => 2], $headers)->assertRedirect();

    $this->get($practice)->assertOk()->assertSeeInOrder(['Choose class', 'Class 10', 'Class 12', 'Choose subject', 'Biology', 'Test type', 'Show tests'])
        ->assertSee('data-class="12"', false)->assertDontSee('Physics');
    $filter = $practice.'?class=12&subject=biology';
    $this->get($filter)->assertOk()->assertSee('Choose a chapter')->assertSeeInOrder(['Ecology', 'Evolution', 'Genetics']);
    $this->get($filter.'&chapter=ecology')->assertOk()->assertSee('No assignments have been published for this chapter yet.');
    $this->get($filter.'&chapter=missing')->assertNotFound();
    $this->get($filter.'&chapter[]=ecology')->assertNotFound();
    $otherSubject = $db->table('subjects')->insertGetId(['class_id' => $class, 'name' => 'Chemistry', 'slug' => 'chemistry']);
    $db->table('chapters')->insert(['subject_id' => $otherSubject, 'title' => 'Solutions', 'slug' => 'solutions', 'number' => 1]);
    $this->get($filter.'&chapter=solutions')->assertNotFound();

    foreach ([
        ['chapter', 'Ecology check', $chapter, $filter.'&mode=chapter&chapter=ecology'],
        ['chapter', 'Genetics check', $genetics, $filter.'&mode=chapter&chapter=genetics'],
        ['full', 'Biology review', $chapter, $filter.'&mode=full'],
    ] as [$mode, $title, $chapterId, $url]) {
        $this->post($admin.'/assignments', [
            'class_id' => $class, 'subject_id' => $subject, 'chapter_id' => $mode === 'chapter' ? $chapterId : null,
            'scope' => $mode, 'source' => 'manual', 'difficulty' => 'easy', 'title' => $title,
        ], $headers)->assertRedirect();
        $id = $db->table('assignments')->where('title', $title)->value('id');
        $draft = $admin.'/assignments/'.$id;
        $this->post($draft.'/questions', [
            'prompt' => 'Which term describes interactions among organisms and their environment?',
            'options' => ['A' => 'Ecology', 'B' => 'Anatomy', 'C' => 'Taxonomy', 'D' => 'Genetics'],
            'correct_option' => 'A', 'reasoning' => 'Ecology studies these interactions.',
            'chapter_id' => $chapterId,
        ], $headers)->assertRedirect();
        $this->get($url)->assertOk()->assertDontSee($title);
        $revision = $this->get($draft, $headers)->assertOk()->viewData('revision');
        $this->post($draft.'/publish', compact('revision'), $headers)->assertRedirect();
        $this->get($url)->assertOk()->assertSee($title)
            ->assertSee('/practice/assignments/'.$id)->assertDontSee('Ecology studies these interactions.');
    }

    $this->get($filter)->assertSeeInOrder(['Ecology', 'Evolution', 'Genetics'])
        ->assertSee($filter.'&mode=chapter&chapter=ecology')->assertDontSee('Ecology check')->assertDontSee('/practice/assignments/');
    $this->get($filter.'&chapter=ecology')->assertSee('Ecology check')->assertSee('All chapters')
        ->assertSee($filter.'&mode=chapter')->assertDontSee('Genetics check')->assertDontSee('Biology review');
    $this->get($filter.'&chapter=genetics')->assertSee('Genetics check')->assertDontSee('Ecology check');
    $this->get($filter.'&chapter=evolution')->assertOk()->assertSee('No assignments have been published for this chapter yet.');
    $this->get($filter.'&mode=full')->assertSee('Biology review')->assertDontSee('Ecology check')->assertDontSee('Choose a chapter');
    $this->get($practice.'?class=10&subject=biology&chapter=ecology')->assertNotFound();
    $this->get($practice.'/assignments/1')->assertOk()->assertSee($filter.'&mode=chapter&chapter=ecology');
    $this->post($admin.'/assignments/1/unpublish', ['version' => 2], $headers)->assertRedirect();
    $this->get($filter.'&chapter=ecology')->assertOk()->assertSee('No assignments have been published for this chapter yet.');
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
