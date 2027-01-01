<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\Support\PracticeBiologySeeder;

beforeEach(function () {
    setUpPracticeAdminDatabase();
    $this->seed(PracticeBiologySeeder::class);
    $this->db = DB::connection('supabase_progress');
    $this->db->table('admins')->insert(['email' => 'owner@example.test', 'active' => true]);
    $this->headers = ['Cf-Access-Jwt-Assertion' => practiceAdminToken()];
    $this->admin = 'https://'.config('practice.admin_host').'/assignments';
    $this->draft = $this->admin.'/1';
    $this->student = 'https://app.tareshwartutorials.com';
    config(['app.url' => $this->student]);
    $this->catalog = $this->student.'/practice?class=12&subject=biology';
    $this->link = $this->student.'/practice/assignments/1';
    $biology = $this->db->table('subjects')->sole();
    $this->assignment = [
        'class_id' => $biology->class_id, 'subject_id' => $biology->id, 'source' => 'manual',
        'chapter_id' => $this->db->table('chapters')->where('number', 1)->value('id'),
        'scope' => 'chapter', 'title' => 'Pollen and fertilisation', 'difficulty' => 'easy',
    ];
    $this->item = [
        'prompt' => 'Where does pollen land?',
        'options' => ['A' => 'Ovary', 'B' => 'Stigma', 'C' => 'Anther', 'D' => 'Style'],
        'correct_option' => 'B', 'reasoning' => 'The stigma receives pollen.',
    ];
    $this->publish = function (): void {
        $draft = $this->get($this->draft, $this->headers)->assertOk()->assertSee('Confirm publish');
        $this->post($this->draft.'/publish', ['revision' => $draft->viewData('revision')], $this->headers)
            ->assertRedirect($this->admin.'#published');
    };
});

test('a Class 12 Biology assignment keeps one student link through unpublish, edits and republication', function () {
    $this->post($this->admin, $this->assignment, $this->headers)->assertRedirect();
    $this->post($this->draft.'/questions', $this->item, $this->headers)->assertRedirect();
    $this->get($this->catalog)->assertOk()->assertDontSee($this->assignment['title']);
    $this->get($this->link)->assertNotFound();
    $this->post($this->link, ['delivery' => 'screen', 'version' => 1])->assertNotFound();

    ($this->publish)();
    $this->get($this->admin, $this->headers)->assertOk()->assertSee('Confirm unpublish')
        ->assertSee($this->link)->assertSee('Copy link')->assertDontSee('href="/assignments/1"', false);
    $this->get('https://'.config('practice.admin_host'), $this->headers)->assertOk()->assertSee('Manage catalog')->assertDontSee('Biology overview');
    $this->post($this->draft.'/questions', $this->item, $this->headers)->assertNotFound();
    $chapterPage = $this->catalog.'&mode=chapter&chapter=sexual-reproduction-in-flowering-plants';
    $this->get($this->catalog)->assertOk()->assertSee($chapterPage)->assertDontSee($this->link);
    $this->get($chapterPage)->assertOk()->assertSee($this->link)->assertSee($this->assignment['title'])
        ->assertSee('1 question')->assertDontSee('Six questions in each free assignment')->assertDontSee($this->item['prompt'])
        ->assertDontSee($this->item['reasoning'])->assertDontSee(config('practice.admin_host'))->assertHeaderContains('Cache-Control', 'no-store');
    $this->get($this->catalog.'&mode=full')->assertDontSee($this->link);
    $this->get($this->student.'/practice?subject=physics')->assertDontSee($this->link);
    $this->get($this->link)->assertOk()->assertSee('Class 12 Biology')->assertSee($this->assignment['title'])
        ->assertSee('name="version" value="2"', false)->assertDontSee($this->item['prompt'])->assertDontSee($this->item['reasoning']);
    $this->post($this->link, ['delivery' => 'screen', 'version' => 2])->assertRedirect();
    $attempt = $this->student.'/practice/attempts/'.session('practice.attempt.id');
    $this->get($attempt)->assertOk()->assertSee($this->item['prompt'])->assertDontSee($this->item['reasoning']);

    $this->post($this->draft.'/unpublish', ['version' => 2], $this->headers)->assertRedirect($this->draft);
    $this->get($this->catalog)->assertOk()->assertDontSee($this->link);
    $this->get($this->link)->assertNotFound();
    $this->post($this->link, ['delivery' => 'screen', 'version' => 2])->assertNotFound();
    $question = $this->get($this->draft, $this->headers)->assertOk()->viewData('questions')->sole();
    $changed = [...$this->item, 'prompt' => 'Which structure produces pollen?', 'correct_option' => 'C',
        'reasoning' => 'Pollen develops in the anther.', 'revision' => $question->revision];
    $this->patch($this->draft.'/questions/1', $changed, $this->headers)->assertRedirect($this->draft.'#question-1');
    ($this->publish)();
    $this->post($this->draft.'/unpublish', ['version' => 2], $this->headers)->assertSessionHasErrors('unpublish');
    $this->get($this->link)->assertOk()->assertSee('name="version" value="3"', false);
    $this->post($this->link, ['delivery' => 'screen', 'version' => 2])->assertSessionHasErrors('version');
    $this->post($attempt, ['answers' => [1]])->assertRedirect();
    $this->get($attempt)->assertOk()->assertSee('1 of 1')->assertSee($this->item['reasoning'])->assertSee($this->link)->assertSee($chapterPage);
    $this->post($this->link, ['delivery' => 'screen', 'version' => 3])->assertRedirect();
    $this->get($this->student.'/practice/attempts/'.session('practice.attempt.id'))->assertOk()
        ->assertSee($changed['prompt'])->assertDontSee($this->item['prompt']);
    expect($this->db->table('assignment_versions')->where('version', 2)->value('snapshot'))->toContain($this->item['prompt']);
    $this->assertDatabaseHas('activity_logs', ['action' => 'assignment.1.published:3'], 'supabase_progress');
    $this->assertDatabaseHas('activity_logs', ['action' => 'assignment.1.unpublished:2'], 'supabase_progress');
});

test('only the private admin can publish a complete current draft', function () {
    $this->post($this->admin, $this->assignment, $this->headers)->assertRedirect();
    foreach (['publish', 'unpublish'] as $action) {
        $this->post($this->draft.'/'.$action)->assertNotFound();
        $this->post($this->student.'/assignments/1/'.$action, [], $this->headers)->assertNotFound();
    }
    $empty = $this->get($this->draft, $this->headers)->assertDontSee('Confirm publish')->viewData('revision');
    $this->post($this->draft.'/publish', ['revision' => $empty], $this->headers)->assertSessionHasErrors('publish');
    $this->post($this->draft.'/questions', $this->item, $this->headers)->assertRedirect();
    $this->post($this->draft.'/publish', ['revision' => $empty], $this->headers)->assertSessionHasErrors('publish');
    $this->db->table('question_options')->where('label', 'B')->delete();
    $revision = $this->get($this->draft, $this->headers)->viewData('revision');
    $this->post($this->draft.'/publish', compact('revision'), $this->headers)->assertSessionHasErrors('publish');
    expect($this->db->table('assignment_versions')->count())->toBe(1);
    $this->assertDatabaseHas('assignments', ['status' => 'draft'], 'supabase_progress');
    $this->get($this->link)->assertNotFound();
});

test('published full syllabus Biology CSV tests grade by chapter without bundled chapter links', function () {
    $csv = "chapter_number,question,option_a,option_b,option_c,option_d,correct_option,solution,reasoning,topic,passage\n"
        ."1,Where does pollen land?,Ovary,Stigma,Anther,Style,B,,The stigma receives pollen.,,\n"
        ."13,Which diversity varies within one species?,Genetic,Species,Ecological,Ecosystem,A,,Individuals carry different alleles.,,\n";
    $this->post($this->admin, [...$this->assignment, 'chapter_id' => null, 'scope' => 'full', 'source' => 'csv',
        'csv' => UploadedFile::fake()->createWithContent('biology.csv', $csv)], $this->headers)->assertRedirect($this->draft);
    ($this->publish)();
    $this->get($this->catalog)->assertDontSee($this->link);
    $this->get($this->catalog.'&mode=full')->assertOk()->assertSee($this->link)->assertSee('2 questions');
    $this->post($this->link, ['delivery' => 'screen', 'version' => 2])->assertRedirect();
    $attempt = $this->student.'/practice/attempts/'.session('practice.attempt.id');
    $this->post($attempt, ['answers' => [1, 3]])->assertRedirect();
    $this->get($attempt)->assertOk()->assertSee('1 of 2')->assertSee('Score by chapter')
        ->assertSee('Biodiversity and its Conservation')->assertDontSee('/practice/tests/')->assertSee($this->link);
});

test('published assignments for a separate class and subject stay in their own practice filters', function () {
    $class = $this->db->table('classes')->insertGetId(['name' => 'Class 11', 'slug' => 'class-11']);
    $subject = $this->db->table('subjects')->insertGetId(['name' => 'Botany', 'slug' => 'botany', 'class_id' => $class]);
    $chapter = $this->db->table('chapters')->insertGetId(['title' => 'Flowers', 'slug' => 'flowers', 'number' => 1, 'subject_id' => $subject]);
    $this->post($this->admin, [...$this->assignment, 'class_id' => $class, 'subject_id' => $subject, 'chapter_id' => $chapter], $this->headers)->assertRedirect();
    $this->post($this->draft.'/questions', $this->item, $this->headers)->assertRedirect();
    ($this->publish)();
    $this->get($this->catalog)->assertOk()->assertSee('Class 11')->assertDontSee($this->link);
    $this->get($this->student.'/practice?class=11&subject=botany&chapter=flowers')->assertOk()->assertSee($this->link)->assertDontSee('Class 12 Biology practice');
    $this->get($this->link)->assertOk()->assertSee('Class 11 Botany');
});

test('the Practice page shows an empty catalogue without a database', function () {
    config(['database.connections.supabase_progress.url' => null]);
    $this->get($this->catalog)->assertOk()->assertSee('No practice classes are available yet.');
    $this->get($this->link)->assertNotFound();
});

test('an unexpected database schema hides the student catalogue', function () {
    config(['database.connections.supabase_progress.search_path' => 'public']);
    DB::purge('supabase_progress');
    $this->get($this->catalog)->assertOk()->assertSee('Practice tests are temporarily unavailable')->assertDontSee($this->link);
    $this->get($this->link)->assertStatus(503);
});
