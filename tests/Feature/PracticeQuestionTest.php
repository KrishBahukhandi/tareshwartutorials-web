<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\Support\ArchivedPracticeBank;
use Tests\Support\PracticeBiologySeeder;

beforeEach(function () {
    setUpPracticeAdminDatabase();
    $this->seed(PracticeBiologySeeder::class);
    $this->db = DB::connection('supabase_progress');
    $this->db->table('admins')->insert(['email' => 'owner@example.test', 'active' => true]);
    $this->headers = ['Cf-Access-Jwt-Assertion' => practiceAdminToken()];
    $this->url = 'https://'.config('practice.admin_host').'/assignments';
    $this->draft = $this->url.'/1';
    $this->questions = $this->draft.'/questions';
    $this->preview = $this->draft.'/preview';
    $biology = $this->db->table('subjects')->sole();
    $this->chapters = $this->db->table('chapters')->pluck('id', 'number');
    $this->assignment = [
        'class_id' => $biology->class_id, 'subject_id' => $biology->id, 'source' => 'manual',
        'chapter_id' => $this->chapters[1], 'scope' => 'chapter', 'title' => 'Flowering plants', 'difficulty' => 'easy',
    ];
    $this->item = [
        'prompt' => 'Where does pollen land?',
        'options' => ['A' => 'Ovary', 'B' => 'Stigma', 'C' => 'Anther', 'D' => 'Style'],
        'correct_option' => 'B', 'reasoning' => 'The stigma receives pollen.',
        'topic' => 'Pollination', 'solution' => 'Identify the receptive surface.', 'passage' => 'Observe a flower.',
    ];
});

test('Class 12 Biology drafts can start manually, be edited, and be emptied safely', function () {
    $this->get($this->url, $this->headers)->assertOk()->assertSee('Write manually');
    $this->post($this->url, $this->assignment, $this->headers)->assertRedirect($this->questions.'/create');
    expect($this->db->table('imports')->count())->toBe(0);
    $this->get($this->questions.'/create', $this->headers)->assertOk()->assertSee('Add question')
        ->assertSee('Sexual Reproduction in Flowering Plants')->assertDontSee('name="chapter_id"', false);
    $this->get($this->preview, $this->headers)->assertRedirect($this->draft)->assertSessionHasErrors('preview');
    $this->post($this->questions, $this->item + ['after' => 'another'], $this->headers)->assertRedirect($this->questions.'/create');
    $this->get($this->draft, $this->headers)->assertOk()->assertSee('1 question')->assertSee('Student preview')->assertSee('Confirm removal');
    $edit = $this->get($this->questions.'/1/edit', $this->headers)->assertOk()->assertSee('Edit question 1')
        ->assertSee('Stigma')->assertSee('The stigma receives pollen.')->assertSee('Observe a flower.');
    $revision = $edit->viewData('question')->revision;
    $changed = [...$this->item, 'prompt' => 'Which structure produces pollen?', 'correct_option' => 'C',
        'reasoning' => 'Pollen develops in the anther.', 'topic' => 'Pollen', 'solution' => '', 'passage' => '', 'revision' => $revision];
    $changed['options']['D'] = 'Petal';
    $this->patch($this->questions.'/1', $changed, $this->headers)->assertRedirect($this->draft.'#question-1');
    $this->assertDatabaseHas('questions', ['id' => 1, 'correct_option' => 'C', 'passage' => null, 'topic' => 'Pollen', 'solution' => null], 'supabase_progress');
    $this->assertDatabaseHas('question_options', ['question_id' => 1, 'label' => 'D', 'content' => 'Petal'], 'supabase_progress');
    $this->patch($this->questions.'/1', $this->item + ['revision' => $revision], $this->headers)->assertSessionHasErrors('revision');
    $this->delete($this->questions.'/1', ['revision' => $revision], $this->headers)->assertSessionHasErrors('revision');
    $draft = $this->get($this->draft, $this->headers)->assertSee('Which structure produces pollen?')->assertDontSee('Where does pollen land?');
    $this->delete($this->questions.'/1', ['revision' => $draft->viewData('questions')->sole()->revision], $this->headers)->assertRedirect($this->draft);
    $this->get($this->draft, $this->headers)->assertOk()->assertSee('Add your first question')->assertDontSee('href="/assignments/1/preview"', false);
    foreach (['questions', 'question_options', 'assignment_questions'] as $table) {
        expect($this->db->table($table)->count())->toBe(0);
    }
    $this->assertDatabaseHas('activity_logs', ['action' => 'assignment.1.question.removed:1'], 'supabase_progress');
});

test('imported Biology questions stay ordered after removing the middle and appending a new question', function () {
    $paper = ArchivedPracticeBank::assignments('biology')[ArchivedPracticeBank::biologyChapterSlugs()[0].'-easy']['questions'];
    $stream = tmpfile();
    fwrite($stream, "question,option_a,option_b,option_c,option_d,correct_option,solution,reasoning,topic,passage\n");
    foreach ($paper as $q) {
        fputcsv($stream, [$q['prompt'], ...$q['options'], 'ABCD'[$q['answer']], '', $q['explanation'], '', ''], escape: '');
    }
    rewind($stream);
    $csv = new UploadedFile(stream_get_meta_data($stream)['uri'], 'chapter.csv', test: true);
    $this->post($this->url, [...$this->assignment, 'source' => 'csv', 'csv' => $csv], $this->headers)->assertRedirect($this->draft);
    fclose($stream);
    $questions = $this->get($this->draft, $this->headers)->viewData('questions');
    $this->delete($this->questions.'/3', ['revision' => $questions[2]->revision], $this->headers)->assertRedirect($this->draft);
    $this->post($this->questions, $this->item, $this->headers)->assertRedirect($this->draft.'#question-7');
    $links = $this->db->table('assignment_questions')->orderBy('position')->get();
    expect($links->pluck('question_id')->all())->toBe([1, 2, 4, 5, 6, 7])
        ->and($links->pluck('position')->all())->toBe(range(1, 6))
        ->and($this->db->table('question_options')->count())->toBe(24);
    $this->get($this->preview, $this->headers)->assertSeeInOrder([$paper[0]['prompt'], $paper[3]['prompt'], $this->item['prompt']])->assertDontSee($paper[2]['prompt']);
});

test('question fields, duplicate prompts and chapter ownership are checked before saving', function () {
    $this->post($this->url, $this->assignment, $this->headers)->assertRedirect();
    foreach ([
        ['prompt', ' '], ['correct_option', 'E'], ['reasoning', null], ['chapter_id', $this->chapters[2]],
        ['options', ['A' => 'a', 'B' => 'a', 'C' => 'c', 'D' => 'd']],
        ['options', ['A' => 'a', 'B' => 'b', 'C' => 'c', 'E' => 'e']],
        ['options', ['A' => 'a', 'B' => '', 'C' => 'c', 'D' => 'd']],
    ] as [$field, $bad]) {
        $this->post($this->questions, [...$this->item, $field => $bad], $this->headers)
            ->assertRedirect($this->questions.'/create')->assertSessionHasErrors();
    }
    expect($this->db->table('questions')->count())->toBe(0);
    $this->post($this->questions, $this->item, $this->headers)->assertRedirect($this->draft.'#question-1');
    $this->post($this->questions, $this->item, $this->headers)->assertSessionHasErrors('prompt');
    expect($this->db->table('questions')->count())->toBe(1);
});

test('full syllabus preview grades private Biology answers by chapter without storing a student attempt', function () {
    Mail::fake();
    $this->post($this->url, [...$this->assignment, 'scope' => 'full', 'chapter_id' => null, 'title' => 'Biology revision'], $this->headers)->assertRedirect();
    $this->get($this->questions.'/create', $this->headers)->assertSee('Biodiversity and its Conservation');
    $this->post($this->questions, $this->item, $this->headers)->assertSessionHasErrors('chapter_id');
    $other = $this->db->table('subjects')->insertGetId(['name' => 'Physics', 'class_id' => $this->assignment['class_id'], 'slug' => 'physics']);
    $chapter = $this->db->table('chapters')->insertGetId(['subject_id' => $other, 'number' => 1, 'slug' => 'light', 'title' => 'Light']);
    $this->post($this->questions, $this->item + ['chapter_id' => $chapter], $this->headers)->assertSessionHasErrors('chapter_id');
    $this->post($this->questions, $this->item + ['chapter_id' => $this->chapters[1]], $this->headers)->assertRedirect($this->draft.'#question-1');
    $second = ['prompt' => 'Which term refers to diversity within one species?',
        'options' => ['A' => 'Genetic diversity', 'B' => 'Species diversity', 'C' => 'Ecological diversity', 'D' => 'Ecosystem diversity'],
        'correct_option' => 'A', 'reasoning' => 'Individuals of the same species can carry different alleles.', 'chapter_id' => $this->chapters[13]];
    $this->post($this->questions, $second, $this->headers)->assertRedirect($this->draft.'#question-2');
    $quiz = $this->get($this->preview, $this->headers)->assertOk()->assertSee('Student preview')->assertSee('Class 12 Biology')
        ->assertSee('Question navigator')->assertSee('Observe a flower.')->assertSee('Review your choices')
        ->assertDontSee($this->item['reasoning'])->assertDontSee($this->item['solution'])->assertDontSee('practice/attempts')
        ->assertHeaderContains('Cache-Control', 'no-store')->assertSessionMissing('practice.attempt');
    $token = $quiz->viewData('attempt')['id'];
    foreach ([[1], [1, 4], [1, 2, 3]] as $answers) {
        $this->post($this->preview, ['answers' => $answers, 'preview_id' => $token], $this->headers)->assertRedirect($this->preview)->assertSessionHasErrors();
    }
    $this->post($this->preview, ['answers' => ['1', '3'], 'preview_id' => $token], $this->headers)
        ->assertOk()->assertSee('1 of 2')->assertSee('50%')->assertSee('Score by chapter')->assertSee('Genetic diversity')
        ->assertSee($this->item['reasoning'])->assertSee($this->item['solution'])->assertSee('Biodiversity and its Conservation')
        ->assertDontSee('/practice/tests/')->assertSessionMissing('practice.attempt');
    $this->post($this->questions, [...$second, 'prompt' => 'Another question'], $this->headers)->assertRedirect();
    $this->post($this->preview, ['answers' => [1, 0], 'preview_id' => $token], $this->headers)->assertRedirect($this->preview)->assertSessionHasErrors('preview');
    $this->assertDatabaseHas('assignments', ['id' => 1, 'status' => 'draft'], 'supabase_progress');
    Mail::assertNothingSent();
});

test('question changes are isolated from shared copies and other or published assignments', function () {
    foreach ([1, 2] as $id) {
        $this->post($this->url, [...$this->assignment, 'title' => 'Draft '.$id], $this->headers)->assertRedirect();
    }
    $this->post($this->questions, $this->item, $this->headers)->assertRedirect();
    $revision = $this->get($this->questions.'/1/edit', $this->headers)->viewData('question')->revision;
    $other = $this->url.'/2/questions/1';
    $this->get($other.'/edit', $this->headers)->assertNotFound();
    $this->patch($other, $this->item + ['revision' => $revision], $this->headers)->assertNotFound();
    $this->delete($other, ['revision' => $revision], $this->headers)->assertNotFound();
    $this->db->table('assignment_questions')->insert(['assignment_version_id' => 2, 'question_id' => 1, 'position' => 1]);
    $this->db->table('assignments')->where('id', 2)->update(['status' => 'published']);
    $this->get($this->url.'/2/preview', $this->headers)->assertNotFound();
    $this->delete($other, ['revision' => $revision], $this->headers)->assertNotFound();
    $this->patch($this->questions.'/1', [...$this->item, 'prompt' => 'New prompt', 'revision' => $revision], $this->headers)->assertRedirect($this->draft.'#question-2');
    $this->assertDatabaseHas('questions', ['id' => 1, 'prompt' => $this->item['prompt']], 'supabase_progress');
    $this->assertDatabaseHas('assignment_questions', ['assignment_version_id' => 2, 'question_id' => 1], 'supabase_progress');
    $this->get($this->preview, $this->headers)->assertSee('New prompt')->assertDontSee($this->item['prompt']);
});

test('the question editor and preview stay behind admin authentication', function () {
    foreach (['/questions/create', '/questions/1/edit', '/preview'] as $path) {
        $this->get($this->draft.$path)->assertNotFound();
        $this->get('https://app.tareshwartutorials.com/assignments/1'.$path, $this->headers)->assertNotFound();
    }
    $this->post($this->questions, $this->item)->assertNotFound();
    $this->patch($this->questions.'/1', $this->item)->assertNotFound();
    $this->delete($this->questions.'/1')->assertNotFound();
    $this->post($this->preview, ['answers' => [1]])->assertNotFound();
});
