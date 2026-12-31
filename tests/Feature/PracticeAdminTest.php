<?php

use App\Support\PracticeCatalog;
use Database\Seeders\PracticeBiologySeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

function practiceAdminToken(array $claims = [], array $header = []): string
{
    static $key = null;
    $key ??= openssl_pkey_new(['private_key_bits' => 2048, 'private_key_type' => OPENSSL_KEYTYPE_RSA]);
    Http::fake(['https://school.cloudflareaccess.com/cdn-cgi/access/certs' => Http::response([
        'public_certs' => [['kid' => 'test', 'cert' => openssl_pkey_get_details($key)['key']]],
    ])]);
    $encode = fn (string $input): string => rtrim(strtr(base64_encode($input), '+/', '-_'), '=');
    $payload = [
        'iss' => 'https://school.cloudflareaccess.com',
        'sub' => 'owner-id', 'type' => 'app', 'aud' => ['practice-only'],
        'iat' => time(), 'nbf' => time(), 'exp' => time() + 1800,
        'email' => 'owner@example.test', ...$claims,
    ];
    $parts = $encode(json_encode(['alg' => 'RS256', 'kid' => 'test', ...$header])).'.'.$encode(json_encode($payload));
    openssl_sign($parts, $signature, $key, OPENSSL_ALGO_SHA256);

    return $parts.'.'.$encode($signature);
}

beforeEach(function () {
    Http::preventStrayRequests();
    config([
        'practice.owner_email' => 'owner@example.test',
        'practice.access_team' => 'school',
        'practice.access_audience' => 'practice-only',
        'database.connections.supabase_progress' => ['driver' => 'sqlite', 'database' => ':memory:', 'url' => 'sqlite:///:memory:', 'search_path' => 'practice', 'sslmode' => 'require'],
    ]);
    DB::purge('supabase_progress');
    $this->origin = 'https://'.config('practice.admin_host');
    $this->practiceDb = DB::connection('supabase_progress');
    foreach (glob(database_path('migrations/practice/*.php')) as $file) {
        (require $file)->up();
    }
});

test('the Biology pilot seeds once on a separate connection with no default admin', function () {
    $this->seed(PracticeBiologySeeder::class);
    $this->seed(PracticeBiologySeeder::class);
    expect($this->practiceDb->table('classes')->pluck('name')->all())->toBe(['Class 12'])
        ->and($this->practiceDb->table('subjects')->pluck('name')->all())->toBe(['Biology'])
        ->and($this->practiceDb->table('chapters')->orderBy('number')->pluck('number')->all())->toBe(range(1, 13))
        ->and($this->practiceDb->table('admins')->count())->toBe(0)
        ->and($this->practiceDb->table('assignments')->count())->toBe(0)
        ->and(DB::getDefaultConnection())->toBe('sqlite');
});

test('practice admin stays private on the student site and without a valid assertion', function () {
    $this->get('/practice')->assertOk()->assertDontSee(config('practice.admin_host'))->assertDontSee('Practice admin');
    $this->get($this->origin)->assertNotFound()->assertDontSee('Assignment coverage');
    $this->get($this->origin.'/register')->assertNotFound();
    $this->get($this->origin.'/login')->assertNotFound();
    $this->get($this->origin.'/practice')->assertNotFound();
    $this->get($this->origin, ['Cf-Access-Authenticated-User-Email' => 'owner@example.test'])->assertNotFound();
    $this->get($this->origin, ['Cf-Access-Jwt-Assertion' => 'invalid'])->assertNotFound();
    $this->post($this->origin.'/sign-out')->assertNotFound();
    Http::assertNothingSent();
});

test('a valid token alone cannot grant membership or bypass a disabled account', function () {
    $headers = ['Cf-Access-Jwt-Assertion' => practiceAdminToken()];
    $this->get($this->origin, $headers)->assertNotFound();
    $this->practiceDb->table('admins')->insert(['email' => 'owner@example.test']);
    $this->get($this->origin, $headers)->assertNotFound();
    $this->practiceDb->table('admins')->update(['active' => true]);
    $this->get('http://'.config('practice.admin_host'), $headers)->assertNotFound();
    $this->get('https://app.tareshwartutorials.com/', $headers)->assertDontSee('Assignment coverage');
    config(['practice.access_audience' => null]);
    $this->get($this->origin, $headers)->assertNotFound();
    expect($this->practiceDb->table('activity_logs')->count())->toBe(0);
});

test('signed assertions must match the application, identity and validity window', function (array $claims, array $header) {
    $this->practiceDb->table('admins')->insert(['email' => 'owner@example.test', 'active' => true]);
    $this->get($this->origin, ['Cf-Access-Jwt-Assertion' => practiceAdminToken($claims, $header)])->assertNotFound();
})->with([
    'wrong issuer' => [['iss' => 'https://other.cloudflareaccess.com'], []],
    'wrong audience' => [['aud' => ['student-app']], []],
    'expired' => [['exp' => 1], []],
    'future' => [['nbf' => time() + 600], []],
    'over one hour' => [['exp' => time() + 86400], []],
    'not the owner' => [['email' => 'other@example.test'], []],
    'not an application token' => [['type' => 'org'], []],
    'unknown key' => [[], ['kid' => 'other']],
    'wrong algorithm' => [[], ['alg' => 'none']],
]);

test('an active admin sees all 42 Biology sets without answer keys and can sign out', function () {
    $this->seed(PracticeBiologySeeder::class);
    $this->practiceDb->table('admins')->insert(['email' => 'owner@example.test', 'active' => true]);
    $token = practiceAdminToken();
    $headers = ['Cf-Access-Jwt-Assertion' => $token];
    $chapter = $this->get($this->origin, $headers)->assertOk()
        ->assertHeaderContains('Cache-Control', 'no-store')->assertHeaderContains('X-Robots-Tag', 'noindex')
        ->assertSee('Class 12 Biology')->assertSee('234')->assertSee('39')->assertDontSee($token)
        ->assertSee('Sexual Reproduction in Flowering Plants')->assertSee('Biodiversity and its Conservation');
    $full = $this->get($this->origin.'/?mode=full', $headers)->assertOk()->assertSee('39 Q');
    foreach (PracticeCatalog::assignments('biology') as $slug => $test) {
        if (isset($test['difficulty'])) {
            ($test['mode'] === 'full' ? $full : $chapter)->assertSee(config('app.url').'/practice/tests/biology/'.$slug)
                ->assertDontSee($test['questions'][0]['explanation']);
        }
    }
    $this->get($this->origin)->assertNotFound();
    $this->get($this->origin, ['Cf-Access-Jwt-Assertion' => $token.'xx'])->assertNotFound();
    $this->post($this->origin.'/sign-out', [], $headers)->assertRedirect($this->origin.'/cdn-cgi/access/logout')
        ->assertSessionMissing('practice_admin.assertion');
    expect($this->practiceDb->table('activity_logs')->orderBy('id')->pluck('action')->all())->toBe(['sign_in', 'sign_out']);
    $this->practiceDb->table('admins')->update(['active' => false]);
    $this->get($this->origin, $headers)->assertNotFound();
});

test('practice setup refuses other projects or schema overrides before making changes', function (string $url) {
    DB::purge('supabase_progress');
    config(['database.connections.supabase_progress' => ['url' => $url, 'driver' => 'pgsql', 'sslmode' => 'require', 'search_path' => 'practice']]);
    $this->artisan('practice:prepare-admin')->expectsOutput('Practice setup skipped. Check the project, schema and SSL settings.')->assertFailed();
})->with([
    'postgresql://example.test/postgres',
    'postgresql://db.fpuzbcehtoljadawepxv.supabase.co/postgres?search_path=public',
    'postgresql://db.fpuzbcehtoljadawepxv.supabase.co/postgres?sslmode=disable',
]);

test('an admin manages classes, subjects and chapters through the private catalog', function () {
    $this->practiceDb->table('admins')->insert(['email' => 'owner@example.test', 'active' => true]);
    $headers = ['Cf-Access-Jwt-Assertion' => practiceAdminToken()];
    $root = $this->origin.'/catalog';

    $this->get($root, $headers)->assertOk()->assertSee('Add a class')->assertSee('No classes yet');
    $this->post($root, ['label' => 'Class 11'], $headers)->assertRedirect($root);
    $class = $this->practiceDb->table('classes')->sole();
    $this->patch($root.'/'.$class->id, ['label' => 'Grade 11'], $headers)->assertRedirect($root);
    $this->assertDatabaseHas('classes', ['id' => $class->id, 'name' => 'Grade 11', 'slug' => 'class-11'], 'supabase_progress');

    $subjects = $root.'/classes/'.$class->id.'/subjects';
    $this->get($root, $headers)->assertOk()->assertSee('Grade 11')->assertSee('/catalog/classes/'.$class->id.'/subjects', false)->assertSee('Changes saved.', false);
    $this->get($subjects, $headers)->assertOk()->assertSee('Add a subject')->assertSee('Grade 11');
    $this->post($subjects, ['label' => 'हिन्दी'], $headers)->assertRedirect($subjects);
    $this->get($subjects, $headers)->assertOk()->assertSee('हिन्दी');
    $this->post($subjects, ['label' => 'Chemistry'], $headers)->assertRedirect($subjects);
    $subject = $this->practiceDb->table('subjects')->where('slug', 'chemistry')->sole();
    $this->patch($subjects.'/'.$subject->id, ['label' => 'Applied Chemistry'], $headers)->assertRedirect($subjects);

    $chapters = $subjects.'/'.$subject->id.'/chapters';
    $this->get($chapters, $headers)->assertOk()->assertSee('Add a chapter')->assertSee('Applied Chemistry');
    $this->post($chapters, ['number' => 3, 'label' => 'Atomic Structure'], $headers)->assertRedirect($chapters);
    $this->post($chapters, ['number' => 1, 'label' => 'Basic Concepts'], $headers)->assertRedirect($chapters);
    $chapter = $this->practiceDb->table('chapters')->where('number', 3)->first();
    $this->get($chapters, $headers)->assertOk()->assertSeeInOrder(['Basic Concepts', 'Atomic Structure']);
    $this->get($chapters.'?edit='.$chapter->id, $headers)->assertOk()->assertSee('Save changes');
    $this->patch($chapters.'/'.$chapter->id, ['number' => 2, 'label' => 'Structure of Atom'], $headers)->assertRedirect($chapters);
    $this->assertDatabaseHas('chapters', ['number' => 2, 'title' => 'Structure of Atom', 'slug' => 'atomic-structure', 'subject_id' => $subject->id], 'supabase_progress');

    $this->get($chapters.'?remove='.$chapter->id, $headers)->assertOk()->assertSee('Remove Structure of Atom?');
    $this->delete($chapters.'/'.$chapter->id, [], $headers)->assertRedirect($chapters);
    $this->assertDatabaseMissing('chapters', ['id' => $chapter->id], 'supabase_progress');
    $this->assertDatabaseHas('activity_logs', ['action' => 'catalog.chapters.deleted:'.$chapter->id], 'supabase_progress');
});

test('catalog mutations require admin access and cannot target a different parent', function () {
    $this->seed(PracticeBiologySeeder::class);
    $this->practiceDb->table('admins')->insert(['email' => 'owner@example.test', 'active' => true]);
    $headers = ['Cf-Access-Jwt-Assertion' => practiceAdminToken()];
    $root = $this->origin.'/catalog';
    $biology = $this->practiceDb->table('subjects')->sole();
    $chapter = $this->practiceDb->table('chapters')->where('number', 1)->first();
    $otherClass = $this->practiceDb->table('classes')->insertGetId(['slug' => 'class-11', 'name' => 'Class 11']);
    $otherSubject = $this->practiceDb->table('subjects')->insertGetId(['class_id' => $biology->class_id, 'slug' => 'physics', 'name' => 'Physics']);
    $otherChapters = $root.'/classes/'.$biology->class_id.'/subjects/'.$otherSubject.'/chapters';

    $this->get($root)->assertNotFound();
    $this->post($root, ['label' => 'Unapproved'], [])->assertNotFound();
    $this->get('https://app.tareshwartutorials.com/catalog', $headers)->assertNotFound();
    $this->get($otherChapters.'?edit='.$chapter->id, $headers)->assertNotFound();
    $this->patch($otherChapters.'/'.$chapter->id, ['label' => 'Wrong subject', 'number' => 1], $headers)->assertNotFound();
    $this->delete($root.'/classes/'.$otherClass.'/subjects/'.$biology->id, [], $headers)->assertNotFound();
    $this->practiceDb->table('admins')->update(['active' => false]);
    $this->delete($root.'/'.$otherClass, [], $headers)->assertNotFound();
});

test('catalog rejects duplicate and invalid values and protects bundled Biology entries', function () {
    $this->seed(PracticeBiologySeeder::class);
    $this->practiceDb->table('admins')->insert(['email' => 'owner@example.test', 'active' => true]);
    $headers = ['Cf-Access-Jwt-Assertion' => practiceAdminToken()];
    $root = $this->origin.'/catalog';
    $biology = $this->practiceDb->table('subjects')->sole();
    $chapter = $this->practiceDb->table('chapters')->where('number', 1)->first();
    $subjects = $root.'/classes/'.$biology->class_id.'/subjects';
    $chapters = $subjects.'/'.$biology->id.'/chapters';

    $this->from($root)->post($root, ['label' => 'class 12'], $headers)->assertSessionHasErrors('label');
    $this->from($subjects)->post($subjects, ['label' => 'Biology'], $headers)->assertSessionHasErrors('label');
    $this->from($chapters)->post($chapters, ['number' => 1, 'label' => 'Duplicate number'], $headers)->assertSessionHasErrors('number');
    $this->from($chapters)->post($chapters, ['number' => 0, 'label' => 'Invalid number'], $headers)->assertSessionHasErrors('number');
    $this->from($chapters)->patch($chapters.'/'.$chapter->id, ['number' => 15, 'label' => $chapter->title], $headers)->assertSessionHasErrors('number');
    $this->from($chapters)->delete($chapters.'/'.$chapter->id, [], $headers)->assertSessionHasErrors('remove');
    $this->from($subjects)->delete($subjects.'/'.$biology->id, [], $headers)->assertSessionHasErrors('remove');

    $this->post($chapters, ['number' => 14, 'label' => 'Extra Revision'], $headers)->assertRedirect($chapters);
    $this->seed(PracticeBiologySeeder::class);
    expect($this->practiceDb->table('chapters')->count())->toBe(14);
    $this->get($chapters, $headers)->assertOk()->assertSee('Extra Revision');
    $this->get($this->origin, $headers)->assertOk()->assertSee('39')->assertDontSee('Extra Revision');
});

test('deletion leaves nonempty classes subjects and chapters intact', function () {
    $this->practiceDb->table('admins')->insert(['email' => 'owner@example.test', 'active' => true]);
    $headers = ['Cf-Access-Jwt-Assertion' => practiceAdminToken()];
    $root = $this->origin.'/catalog';
    $class = $this->practiceDb->table('classes')->insertGetId(['name' => 'Class 10', 'slug' => 'class-10']);
    $subject = $this->practiceDb->table('subjects')->insertGetId(['class_id' => $class, 'name' => 'Science', 'slug' => 'science']);
    $chapter = $this->practiceDb->table('chapters')->insertGetId(['subject_id' => $subject, 'title' => 'Light', 'number' => 1, 'slug' => 'light']);
    $this->practiceDb->table('assignments')->insert(['subject_id' => $subject, 'chapter_id' => $chapter, 'title' => 'Light test', 'slug' => 'light-test', 'difficulty' => 'easy']);
    $subjects = $root.'/classes/'.$class.'/subjects';
    $chapters = $subjects.'/'.$subject.'/chapters';

    $this->get($root.'?remove='.$class, $headers)->assertOk()->assertSee('Remove its linked subjects first.');
    $this->from($root)->delete($root.'/'.$class, [], $headers)->assertSessionHasErrors('remove');
    $this->from($subjects)->delete($subjects.'/'.$subject, [], $headers)->assertSessionHasErrors('remove');
    $this->from($chapters)->delete($chapters.'/'.$chapter, [], $headers)->assertSessionHasErrors('remove');
    expect($this->practiceDb->table('chapters')->count())->toBe(1)
        ->and($this->practiceDb->table('subjects')->count())->toBe(1)
        ->and($this->practiceDb->table('classes')->count())->toBe(1);
});
