<?php

use App\Models\FreeResource;
use App\Models\User;
use Database\Seeders\ChapterNotesSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function libraryNote(array $attributes = []): FreeResource
{
    return FreeResource::create([
        'title' => 'Consumer Rights',
        'class_level' => '10',
        'subject' => 'Economics',
        'chapter' => 'Chapter 5',
        'type' => 'note',
        'is_published' => true,
        'file_path' => 'notes/consumer_rights_class10.pdf',
        ...$attributes,
    ]);
}

beforeEach(function () {
    Storage::fake('public');
    config(['filesystems.public_files' => 'public']);
});

test('the public catalog is session free and invalidated when notes change', function () {
    $title = 'Evidence and Redressal';
    $this->get('/')->assertOk()->assertCookieMissing(config('session.cookie'))->assertDontSee($title);
    $note = libraryNote(['title' => $title]);
    $this->get('/')->assertOk()->assertSee($title)->assertDontSee('Batches');
    $this->get('/notes?class=10')->assertOk()->assertSee('Economics');
    $note->update(['is_published' => false]);
    $this->get('/')->assertDontSee($title);
    $note->update(['is_published' => true]);
    $this->get('/')->assertSee($title);
    $note->delete();
    $this->get('/')->assertDontSee($title);
});

test('class and subject links have unique canonicals and chapters sort numerically', function () {
    $later = libraryNote(['chapter' => 'Chapter 10', 'title' => 'Later topic']);
    $first = libraryNote(['chapter' => 'Chapter 2', 'title' => 'First topic']);
    $subject = '/notes?class=10&subject=Economics';

    $this->get('/notes')->assertOk()->assertSee('href="'.e(url($subject)).'"', false);
    $this->get($subject)->assertOk()
        ->assertSee('<link rel="canonical" href="'.e(url($subject)).'">', false)
        ->assertSeeInOrder(['First topic', 'Later topic'])
        ->assertSee(route('notes.show', $first))->assertSee(route('notes.show', $later));
    $this->get('/notes?class=12&subject=Economics')->assertOk()->assertDontSee('First topic');
    $this->get('/notes?class[]=10')->assertNotFound();
    $this->get('/notes?subject[]=Math')->assertNotFound();
});

test('notes keep their public page, inline reader and download paths', function () {
    $note = libraryNote();
    $bytes = '%PDF-1.7 original study material';
    Storage::disk('public')->put($note->file_path, $bytes);
    $path = '/notes/'.$note->id;

    $this->get($path)->assertOk()->assertSee('Consumer Rights')->assertSee($path.'/download')
        ->assertSee('"@context":"https:\/\/schema.org"', false)->assertDontSee('<iframe src=', false);
    $this->get($path.'/download?preview=1')->assertOk()
        ->assertHeader('content-type', 'application/pdf')->assertStreamedContent($bytes);
    $this->get($path.'/download')->assertDownload('consumer_rights_class10.pdf')->assertStreamedContent($bytes);
    $this->get('/notes/invalid')->assertNotFound();
});

test('a PDF restored for an uploaded note is served at its original link', function () {
    $note = libraryNote();
    $url = route('notes.download', $note);
    $this->get($url)->assertNotFound();

    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $restore = route('admin.resources.restore', $note);
    $file = UploadedFile::fake()->createWithContent('original.pdf', '%PDF-1.7 restored');
    $this->actingAs($admin)->post($restore, ['file' => $file])->assertSessionHasNoErrors();
    $this->get($url)->assertDownload('consumer_rights_class10.pdf')->assertStreamedContent('%PDF-1.7 restored');
    $this->post($restore, ['file' => $file])->assertSessionHasErrors('file');
    expect($note->fresh()->file_path)->toBe('notes/consumer_rights_class10.pdf');

    $other = libraryNote(['title' => 'Development', 'file_path' => 'notes/no-file.pdf']);
    $this->get(route('notes.download', $other))->assertNotFound()->assertSee('PDF unavailable');
});

test('the chapter pages and PDFs work at their original URLs without a storage service', function (
    int $id, string $title, string $slug, string $topic, string $search
) {
    $this->seed(ChapterNotesSeeder::class);
    config(['filesystems.public_files' => 'offline']);
    $url = '/notes/'.$id;
    $filename = $slug.'.pdf';

    $this->get($url)->assertOk()->assertSee($title)->assertSee($topic)
        ->assertSee('Practice questions and answers')->assertSee($url.'/download?preview=1')
        ->assertSee('href="'.url($url.'/download').'"', false)->assertDontSee('supabase.co')
        ->assertDontSee('Quick revision');
    $this->get('/search?search='.urlencode($search))->assertOk()->assertSee($url);
    $this->get('/sitemap.xml')->assertOk()->assertSee($url);

    $preview = $this->get($url.'/download?preview=1')->assertOk()
        ->assertHeader('Content-Type', 'application/pdf')
        ->assertHeader('Content-Disposition', 'inline; filename='.$filename);
    expect(FreeResource::findOrFail($id)->download_count)->toBe(0);

    $download = $this->get($url.'/download')->assertOk()->assertDownload($filename);
    $file = $download->baseResponse->getFile();
    expect($file->getRealPath())->toBe(realpath(resource_path('revision/'.$filename)))
        ->and($preview->baseResponse->getFile()->getRealPath())->toBe($file->getRealPath())
        ->and(file_get_contents($file->getRealPath(), false, null, 0, 5))->toBe('%PDF-')
        ->and(FreeResource::findOrFail($id)->download_count)->toBe(1);
})->with([
    [58, 'Consumer Rights', 'consumer-rights', 'The six consumer rights', 'class 10 economics chapter 5'],
    [212, 'Rebels and the Raj', 'rebels-and-the-raj', 'The Azamgarh Proclamation', 'class 12 history chapter 10'],
]);

test('priority chapters offer free project and history practice resources', function () {
    $this->seed(ChapterNotesSeeder::class);
    config(['app.bundled_notes_only' => true, 'filesystems.public_files' => 'offline']);
    $sample = route('practice.history.sample');
    $download = route('practice.history.sample.download');

    $this->get('/notes/58')->assertOk()
        ->assertSee('CBSE Class 10 project work, 2026–27')
        ->assertSee('Consumer Rights project checklist')
        ->assertSee('href="#project"', false);
    $this->get('/notes/212')->assertOk()
        ->assertSee('href="'.$sample.'"', false)
        ->assertSee('href="'.$download.'"', false)
        ->assertSee('href="'.route('notes.download', 212).'"', false);

    $this->get($sample.'?ref=chapter')->assertOk()
        ->assertCookieMissing(config('session.cookie'))
        ->assertSee('<link rel="canonical" href="'.$sample.'">', false)
        ->assertSeeInOrder(['Practice questions', 'Model answers and marking points', 'Open the full practice pack'])
        ->assertSee($download)
        ->assertSee(route('practice.history.part-three'))
        ->assertDontSee('₹199');
    $this->get('/sitemap.xml')->assertOk()->assertSee($sample.'</loc>', false);

    $file = $this->get($download)->assertOk()
        ->assertDownload('class-12-history-practice-sample.pdf')
        ->assertHeader('Content-Type', 'application/pdf')
        ->assertCookieMissing(config('session.cookie'))
        ->baseResponse->getFile();
    expect(file_get_contents($file->getRealPath(), false, null, 0, 5))->toBe('%PDF-');
});

test('free study resources are discoverable and downloadable in bundled mode', function (
    string $route, string $note, string $subject, string $heading, string $filename
) {
    $this->seed(ChapterNotesSeeder::class);
    config(['app.bundled_notes_only' => true, 'filesystems.public_files' => 'offline']);
    $page = route($route);
    $download = route($route.'.download');

    foreach (['/', $note, $subject] as $path) {
        $this->get($path)->assertOk()->assertSee($page);
    }
    $this->get($page)->assertOk()
        ->assertSee('<link rel="canonical" href="'.$page.'">', false)
        ->assertSee($heading)
        ->assertSee($download)
        ->assertCookieMissing(config('session.cookie'));
    $this->get('/sitemap.xml')->assertOk()->assertSee($page.'</loc>', false);
    $file = $this->get($download)->assertOk()
        ->assertDownload($filename)
        ->assertHeader('Content-Type', 'application/pdf')
        ->assertCookieMissing(config('session.cookie'))
        ->baseResponse->getFile();
    expect(file_get_contents($file->getRealPath(), false, null, 0, 5))->toBe('%PDF-');
})->with([
    ['practice.history.part-three', '/notes/212', '/notes?class=12&subject=History', 'Theme 12 model answers', 'class-12-history-part-3-practice.pdf'],
    ['projects.consumer-rights', '/notes/58', '/notes?class=10&subject=Economics', 'Record your evidence', 'class-10-consumer-rights-worksheet.pdf'],
]);

test('all legacy lessons and new chapters work without a storage service', function () {
    $this->seed(ChapterNotesSeeder::class);
    $notes = FreeResource::orderBy('id')->get();
    expect($notes->modelKeys())->toBe(range(6, 265));
    $sitemap = $this->get('/sitemap.xml')->assertOk();
    config(['filesystems.public_files' => 'offline']);

    foreach ($notes as $note) {
        $url = '/notes/'.$note->id;
        $sitemap->assertSee(url($url).'</loc>', false);
        $this->get($url)->assertOk()->assertSee($note->displayTitle())
            ->assertSee('In this chapter')->assertSee($url.'/download');
        $this->get($url.'/download?preview=1')->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $download = $this->get($url.'/download')->assertOk()->assertDownload($note->chapterSlug().'.pdf');
        $file = $download->baseResponse->getFile();
        expect(file_get_contents($file->getRealPath(), false, null, 0, 5))->toBe('%PDF-');
    }
});

test('bundled production serves notes and PDFs without writing request counters', function () {
    $this->seed(ChapterNotesSeeder::class);
    config(['app.bundled_notes_only' => true, 'filesystems.public_files' => 'offline']);
    $this->get('/notes/58')->assertOk();
    $this->get('/notes/58/download')->assertDownload('consumer-rights.pdf');
    $note = FreeResource::findOrFail(58);
    expect($note->view_count)->toBe(0)->and($note->download_count)->toBe(0);
});

test('the Class 11 library explains syllabus gaps and cross-class topics without changing their links', function () {
    $this->seed(ChapterNotesSeeder::class);

    $this->get('/notes?class=11&subject=Economics')->assertOk()
        ->assertSee('CBSE Class 11 syllabus check for 2026–27')
        ->assertSee('Statistics for Economics')
        ->assertSee('Official Economics syllabus')->assertSee('Class XII material')
        ->assertSee('/notes/120');
    $this->get('/notes?class=11')->assertOk()->assertSee('Indian Constitution at Work');
    $this->get('/notes?class=10')->assertOk()->assertDontSee('CBSE Class 11 syllabus check');

    $this->get('/notes/120')->assertOk()->assertSee('National Income Accounting')
        ->assertSee('Class XII')->assertSee('Class 12 Economics Notes')->assertSee('/notes/120/download')
        ->assertDontSee('Chapter 5');
    $this->get('/notes/77/download')->assertDownload('thermodynamics-physics-class-11.pdf');
    $this->get('/notes/84/download')->assertDownload('thermodynamics-chemistry-class-11.pdf');
});

test('the Class 12 syllabus separates foundation material from current topics', function () {
    $this->seed(ChapterNotesSeeder::class);
    $this->get('/notes?class=12&subject=Chemistry')->assertOk()
        ->assertSee('CBSE Class 12 syllabus check for 2026–27')
        ->assertSee('Electrochemistry')->assertSee('Class XI foundation')
        ->assertSee('Official Chemistry syllabus')->assertSee('/notes/168');
    $this->get('/notes/168')->assertOk()->assertSee('Class 11 Chemistry Notes')
        ->assertSee('Chemical Thermodynamics')->assertSee('/notes/168/download');
    $this->get('/notes/161/download')->assertDownload('thermodynamics-physics-class-12.pdf');
    $this->get('/notes/168/download')->assertDownload('thermodynamics-chemistry-class-12.pdf');
    $this->get('/search?search=class+12+history+chapter+9')->assertOk()->assertSee('/notes/211');
    $this->get('/notes/236')->assertOk()->assertSee('आरोह भाग 2');
    $this->get('/notes/212/download')->assertDownload('rebels-and-the-raj.pdf');
});

test('Class 12 Chemistry presents all ten CBSE chapters before the foundation notes', function () {
    $this->seed(ChapterNotesSeeder::class);
    $this->get('/notes?class=12&subject=Chemistry')->assertOk()
        ->assertSee('Full notes and PDFs cover all ten Class XII theory units')
        ->assertSeeInOrder([
            'CBSE Class 12 chapters', '/notes/242', '/notes/243', '/notes/244',
            '/notes/245', '/notes/246', '/notes/247', '/notes/248', '/notes/249',
            '/notes/250', '/notes/251', 'Foundation and supplementary notes', '/notes/165',
        ]);
    $this->get('/search?search=class+12+chemistry+chapter+1')->assertOk()
        ->assertSeeInOrder(['/notes/242', '/notes/165']);
    $this->get('/notes/242')->assertOk()->assertSee('Chapter 1')->assertSee('Solutions');
    $this->get('/notes/251/download')->assertDownload('biomolecules-class-12.pdf');
});

test('Class 12 Physics presents all fourteen CBSE chapters before the overview and foundation notes', function () {
    $this->seed(ChapterNotesSeeder::class);

    $this->get('/notes?class=12&subject=Physics')->assertOk()
        ->assertSee('Full notes and PDFs cover all 14 Class XII theory chapters')
        ->assertSeeInOrder([
            'CBSE Class 12 chapters', '/notes/252', '/notes/253', '/notes/254', '/notes/255',
            '/notes/256', '/notes/257', '/notes/258', '/notes/259', '/notes/260', '/notes/261',
            '/notes/262', '/notes/263', '/notes/264', '/notes/265',
            'Foundation and supplementary notes', '/notes/158',
        ]);
    $this->get('/search?search=class+12+physics+chapter+1')->assertOk()
        ->assertSeeInOrder(['/notes/252', '/notes/158']);
    $this->get('/notes/252')->assertOk()->assertSee('Chapter 1')->assertSee('Electric Charges and Fields');
    $this->get('/notes/162/download')->assertDownload('electromagnetism-class-12.pdf');
    $this->get('/notes/265/download')->assertDownload('semiconductor-electronics-materials-devices-and-simple-circuits-class-12.pdf');
});

test('seeding upgrades the old history listing without republishing it or losing counts', function () {
    $this->seed(ChapterNotesSeeder::class);
    $note = FreeResource::findOrFail(212);
    $note->update([
        'title' => 'Rebels and the Raj (Class 12)',
        'is_published' => false,
        'view_count' => 90,
        'chapter' => 'Chapter 6',
    ]);
    $this->seed(ChapterNotesSeeder::class);
    expect(FreeResource::count())->toBe(260)
        ->and($note->refresh()->chapter)->toBe('Chapter 10')
        ->and($note->view_count)->toBe(90)
        ->and($note->is_published)->toBeFalse();

    $this->get('/notes/212')->assertNotFound();
    $this->get('/notes/212/download')->assertNotFound();
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $url = route('admin.resources.preview', $note);
    $this->get($url.'?pdf=1')->assertRedirect(route('login'));
    $this->actingAs($admin)->get($url)->assertOk()->assertSee($url.'?pdf=1');
    $this->get($url.'?pdf=1')->assertOk()->assertHeader('Content-Type', 'application/pdf')
        ->assertHeader('X-Robots-Tag', 'noindex');
    $this->post(route('admin.resources.restore', $note))->assertConflict();
});

test('the chapter seeder protects an unrelated resource using a legacy ID', function () {
    $other = libraryNote(['title' => 'Unrelated']);
    $other->id = 212;
    $other->save();
    expect(fn () => $this->seed(ChapterNotesSeeder::class))->toThrow(RuntimeException::class, 'Note ID 212');
    expect(FreeResource::sole()->title)->toBe('Unrelated');
});

test('only published notes appear on every public surface', function (string $type, bool $published) {
    $note = libraryNote();
    $other = libraryNote(['type' => $type, 'is_published' => $published, 'title' => 'Excluded content']);
    $otherUrl = route('notes.show', $other);

    foreach (['/', '/notes?class=10&subject=Economics', '/search?search=economics', route('notes.show', $note)] as $url) {
        $this->get($url)->assertOk()->assertDontSee('Excluded content');
    }
    $sitemap = $this->get('/sitemap.xml')->assertOk()->assertSee(route('notes.show', $note))
        ->assertSee('class=10&amp;subject=Economics', false)->assertDontSee($otherUrl)->assertDontSee('batches');
    expect(simplexml_load_string($sitemap->getContent()))->toBeInstanceOf(SimpleXMLElement::class);
    $this->get($otherUrl)->assertNotFound();
    $this->get($otherUrl.'/download')->assertNotFound();
})->with([['pyq', true], ['assignment', true], ['note', false]]);

test('search supports query variations, classes and chapter numbers', function () {
    libraryNote();
    libraryNote(['title' => 'Consumer Rights (Class 11)', 'class_level' => '11', 'chapter' => 'Chapter 10']);
    $this->get('/search?search=consumer+rights+class+10+notes+pdf')->assertOk()
        ->assertSee('1 note')->assertSee('Consumer Rights');
    $this->get('/search?search=class+10th+eco+chapter+5')->assertOk()->assertSee('Consumer Rights');
    $this->get('/search?search=chapter+10')->assertOk()->assertSee('Chapter 10')->assertDontSee('Chapter 5');
    $this->get('/search?search=missing')->assertSee('No matching notes');
    $this->get('/search?search[]=bad')->assertBadRequest();
});

test('the retired site and enrollment routes are unavailable', function (string $path) {
    $this->get($path)->assertNotFound();
})->with(['/batches', '/batches/1', '/pyqs', '/assignments', '/register', '/student/dashboard', '/teacher', '/admin/batches']);

test('only active admins can manage and preview notes', function () {
    $draft = libraryNote(['is_published' => false]);
    $pastPaper = libraryNote(['type' => 'pyq', 'title' => 'Old paper']);
    $student = User::factory()->create(['role' => 'student']);
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

    $this->get('/admin')->assertRedirect(route('login'));
    $this->get('/login')->assertOk();
    $this->post('/login', ['email' => $student->email, 'password' => 'password'])->assertSessionHasErrors('email');
    $this->assertGuest();
    $this->actingAs($student)->get('/admin/resources')->assertForbidden();
    $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Consumer Rights')->assertDontSee('Old paper');
    $this->get(route('admin.resources.preview', $draft))->assertOk()->assertHeader('X-Robots-Tag', 'noindex');
    $this->get(route('notes.show', $draft))->assertNotFound();
    $this->get(route('admin.resources.create'))->assertOk();
    $this->patch(route('admin.resources.toggle', $pastPaper))->assertNotFound();
    $this->delete(route('admin.resources.destroy', $pastPaper))->assertNotFound();
    $this->patch(route('admin.resources.toggle', $draft), ['is_published' => 1])->assertRedirect();
    $this->get(route('notes.show', $draft))->assertOk();
    $this->post('/logout')->assertRedirect(route('login'));
    $this->post('/login', ['email' => $admin->email, 'password' => 'password'])->assertRedirect(route('admin.dashboard'));
});

test('the admin upload accepts only notes and respects draft status', function () {
    $this->actingAs(User::factory()->create(['role' => 'admin', 'is_active' => true]));
    $payload = [
        'title' => 'Atoms', 'class_level' => '12', 'subject' => 'Physics', 'is_published' => '0',
        'file' => UploadedFile::fake()->create('atoms.pdf', 12, 'application/pdf'),
    ];
    $this->post('/admin/resources', [...$payload, 'type' => 'pyq'])->assertSessionHasErrors('type');
    $this->post('/admin/resources', $payload)->assertRedirect(route('admin.resources.index'));
    $note = FreeResource::sole();
    expect($note->is_published)->toBeFalse()->and($note->type)->toBe('note');
    Storage::disk('public')->assertExists($note->file_path);
    $this->get(route('notes.show', $note))->assertNotFound();
});
