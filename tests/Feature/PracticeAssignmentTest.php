<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Tests\Support\ArchivedPracticeBank;
use Tests\Support\PracticeBiologySeeder;

beforeEach(function () {
    setUpPracticeAdminDatabase();
    $this->seed(PracticeBiologySeeder::class);
    $this->db = DB::connection('supabase_progress');
    $this->owner = $this->db->table('admins')->insertGetId(['email' => 'owner@example.test', 'active' => true]);
    $this->headers = ['Cf-Access-Jwt-Assertion' => practiceAdminToken()];
    $this->url = 'https://'.config('practice.admin_host').'/assignments';
    $biology = $this->db->table('subjects')->sole();
    $this->input = [
        'class_id' => $biology->class_id, 'subject_id' => $biology->id,
        'chapter_id' => $this->db->table('chapters')->where('number', 1)->value('id'),
        'scope' => 'chapter', 'title' => 'Flowering plants', 'difficulty' => 'easy',
    ];
    $this->columns = "question,option_a,option_b,option_c,option_d,correct_option,solution,reasoning,topic,passage\r\n";
    $this->row = "Where does pollen land?,Ovary,Stigma,Anther,Style,b,,The stigma receives pollen.,Pollination,\r\n";
});

test('all assignment pages, downloads and writes require the private admin', function () {
    foreach (['', '/template/chapter.csv', '/template/full.csv', '/1'] as $path) {
        $this->get($this->url.$path)->assertNotFound();
        $this->get('https://app.tareshwartutorials.com/assignments'.$path, $this->headers)->assertNotFound();
    }
    $this->post($this->url, $this->input)->assertNotFound();
    $this->post('https://app.tareshwartutorials.com/assignments', $this->input, $this->headers)->assertNotFound();
    $this->get($this->url.'/template/other.csv', $this->headers)->assertNotFound();
    $this->get($this->url.'/999', $this->headers)->assertNotFound();
    expect($this->db->table('assignments')->count())->toBe(0);
});

test('Class 12 Biology chapter template round trips as a private ordered draft', function () {
    $this->get($this->url, $this->headers)->assertOk()->assertSee('New assignment')
        ->assertSee('Class 12')->assertSee('Biology')->assertSee('Sexual Reproduction in Flowering Plants')
        ->assertSee('/assignments/template/chapter.csv', false)->assertSee('/assignments/template/full.csv', false)
        ->assertHeaderContains('Cache-Control', 'no-store');
    $header = $this->get($this->url.'/template/chapter.csv', $this->headers)->assertOk()
        ->assertDownload('questions-chapter.csv')->assertHeaderContains('Content-Type', 'text/csv')
        ->assertHeaderContains('Cache-Control', 'no-store')->assertContent($this->columns)->getContent();
    $text = "\xEF\xBB\xBF".$header.$this->row."\r\n".'"Where is ""pollen"" formed?",Anther,Ovule,Stigma,Style,A,"Step 1, identify the stamen.",Anthers contain pollen sacs.,पुष्प,"Line one
Line two <script>alert(1)</script>"';
    $this->post($this->url, [...$this->input, 'status' => 'published', 'csv' => UploadedFile::fake()->createWithContent('biology.csv', $text)], $this->headers)
        ->assertRedirect($this->url.'/1');
    $this->assertDatabaseHas('assignments', ['status' => 'draft', 'chapter_id' => $this->input['chapter_id'], 'difficulty' => 'easy'], 'supabase_progress');
    $this->assertDatabaseHas('assignment_versions', ['version' => 1, 'published_at' => null], 'supabase_progress');
    $this->assertDatabaseHas('imports', ['admin_id' => $this->owner, 'row_count' => 2, 'status' => 'completed'], 'supabase_progress');
    $this->assertDatabaseHas('activity_logs', ['action' => 'assignment.draft.created:1'], 'supabase_progress');
    expect($this->db->table('questions')->orderBy('id')->pluck('correct_option')->all())->toBe(['B', 'A'])
        ->and($this->db->table('question_options')->count())->toBe(8)
        ->and($this->db->table('assignment_questions')->orderBy('position')->pluck('position')->all())->toBe([1, 2]);
    $this->get($this->url.'/1', $this->headers)->assertOk()->assertSee('Draft saved')->assertSee('पुष्प')
        ->assertSeeInOrder(['Where does pollen land?', 'Stigma', 'Correct', 'Where is "pollen" formed?', 'Anther', 'Correct', 'Step 1, identify the stamen.'])
        ->assertSee('<script>alert(1)</script>')->assertDontSee('<script>alert(1)</script>', false);
    $this->get($this->url, $this->headers)->assertSee('Flowering plants')->assertSee('2 questions');
    $this->get($this->url.'/1')->assertNotFound();
    $this->get('https://app.tareshwartutorials.com/practice?class=12&subject=biology')->assertOk()->assertDontSee('Where does pollen land?');
});

test('the full syllabus template imports a complete Class 12 Biology paper across all chapters', function () {
    $header = $this->get($this->url.'/template/full.csv', $this->headers)->assertDownload('questions-full.csv')
        ->assertContent('chapter_number,'.$this->columns)->getContent();
    $paper = ArchivedPracticeBank::assignments('biology')['full-syllabus-medium']['questions'];
    $chapters = $this->db->table('chapters')->pluck('number', 'slug');
    $stream = tmpfile();
    fwrite($stream, $header);
    foreach ($paper as $question) {
        fputcsv($stream, [$chapters[$question['chapter']['slug']], $question['prompt'], ...$question['options'],
            'ABCD'[$question['answer']], '', $question['explanation'], '', $question['passage'] ?? ''], escape: '');
    }
    rewind($stream);
    $csv = new UploadedFile(stream_get_meta_data($stream)['uri'], 'full.csv', test: true);
    $this->post($this->url, [...$this->input, 'scope' => 'full', 'difficulty' => 'medium', 'chapter_id' => null, 'csv' => $csv], $this->headers)
        ->assertRedirect($this->url.'/1');
    fclose($stream);
    $this->assertDatabaseHas('assignments', ['status' => 'draft', 'chapter_id' => null, 'difficulty' => 'medium'], 'supabase_progress');
    $imported = $this->db->table('assignment_questions as aq')->join('questions as q', 'q.id', '=', 'aq.question_id')->orderBy('position')->get();
    expect($imported)->toHaveCount(39)
        ->and($imported->pluck('prompt')->all())->toBe(array_column($paper, 'prompt'))
        ->and($imported->pluck('chapter_id')->unique())->toHaveCount(13)
        ->and($this->db->table('question_options')->count())->toBe(156);
    $this->get($this->url.'/1', $this->headers)->assertOk()->assertSee('Full syllabus')->assertSee('Question 39')->assertSee('Ch. 13');
});

test('broken CSV files leave no questions or drafts behind', function (string $case) {
    $text = $this->columns.$this->row;
    $file = match ($case) {
        'extension' => UploadedFile::fake()->createWithContent('wrong.txt', $text),
        'oversize' => UploadedFile::fake()->create('big.csv', 2049, 'text/csv'),
        'binary' => UploadedFile::fake()->create('image.csv', 20, 'image/png'),
        default => UploadedFile::fake()->createWithContent('bad.csv', match ($case) {
            'header' => 'chapter_number,'.$text,
            'empty' => $this->columns,
            'duplicate' => $text.$this->row,
            'missing cell' => $text."Question,A,B,C,D,A,,Reason,\n",
            'options' => $text."Question,A,B,C,C,A,,Reason,,\n",
            'reasoning' => $text."Question,A,B,C,D,A,,,,\n",
            'answer' => $text."Question,A,B,C,D,E,,Reason,,\n",
            'encoding' => $text."Bad\xFF,A,B,C,D,A,,Reason,,\n",
            'quote' => $text.'Question,A,B,C,D,A,,Reason,,"Unclosed',
            'row limit' => $this->columns.implode('', array_map(fn (int $i): string => "{$i}".$this->row, range(1, 251))),
        }),
    };
    $this->post($this->url, [...$this->input, 'csv' => $file], $this->headers)
        ->assertRedirect($this->url)->assertSessionHasErrors('csv')->assertSessionHasInput('title', 'Flowering plants');
    expect($this->db->table('assignments')->count())->toBe(0)
        ->and($this->db->table('questions')->count())->toBe(0);
})->with(['extension', 'oversize', 'binary', 'header', 'empty', 'duplicate', 'missing cell', 'options', 'reasoning', 'answer', 'encoding', 'quote', 'row limit']);

test('catalog selection and CSV scope are enforced and unknown chapters roll back the entire draft', function () {
    $class = $this->db->table('classes')->insertGetId(['name' => 'Class 11', 'slug' => 'class-11']);
    $subject = $this->db->table('subjects')->insertGetId(['name' => 'Physics', 'slug' => 'physics', 'class_id' => $class]);
    $chapter = $this->db->table('chapters')->insertGetId(['title' => 'Motion', 'slug' => 'motion', 'subject_id' => $subject, 'number' => 88]);
    foreach (['class_id' => $class, 'subject_id' => $subject, 'chapter_id' => $chapter, 'difficulty' => 'other', 'title' => '', 'scope' => 'other'] as $key => $value) {
        $csv = UploadedFile::fake()->createWithContent('bad.csv', $this->columns.$this->row);
        $this->post($this->url, [...$this->input, $key => $value, 'csv' => $csv], $this->headers)->assertSessionHasErrors();
    }
    $csv = UploadedFile::fake()->createWithContent('bad.csv', 'chapter_number,'.$this->columns.'1,'.$this->row."88,Other,A,B,C,D,A,,Reason,,\n");
    $this->post($this->url, [...$this->input, 'scope' => 'full', 'chapter_id' => null, 'csv' => $csv], $this->headers)
        ->assertSessionHasErrors(['csv' => 'Row 3 — chapter 88 is missing from this subject.']);
    foreach (['assignments', 'assignment_versions', 'assignment_questions', 'questions', 'question_options', 'imports'] as $table) {
        expect($this->db->table($table)->count())->toBe(0);
    }
});

test('the chapter one Biology sample imports the six easy questions and answer keys', function () {
    $paper = ArchivedPracticeBank::assignments('biology')[ArchivedPracticeBank::biologyChapterSlugs()[0].'-easy']['questions'];
    $stream = tmpfile();
    fwrite($stream, $this->columns);
    foreach ($paper as $question) {
        fputcsv($stream, [$question['prompt'], ...$question['options'], 'ABCD'[$question['answer']], '',
            $question['explanation'], '', $question['passage'] ?? ''], escape: '', eol: "\r\n");
    }
    rewind($stream);
    $csv = new UploadedFile(stream_get_meta_data($stream)['uri'], 'chapter-1.csv', test: true);
    $this->post($this->url, [...$this->input, 'csv' => $csv], $this->headers)->assertRedirect($this->url.'/1');
    fclose($stream);
    $this->get($this->url.'/1', $this->headers)->assertOk()->assertSee('6 questions')->assertSeeInOrder(array_column($paper, 'prompt'));
    $questions = $this->db->table('assignment_questions as aq')->join('questions as q', 'q.id', '=', 'aq.question_id')->orderBy('position')->get();
    foreach ($questions as $index => $question) {
        $answers = $this->db->table('question_options')->where('question_id', $question->id)->orderBy('label')->pluck('content', 'label');
        expect($answers->values()->all())->toBe($paper[$index]['options'])
            ->and($answers[$question->correct_option])->toBe($paper[$index]['options'][$paper[$index]['answer']])
            ->and($question->reasoning)->toBe($paper[$index]['explanation']);
    }
});
