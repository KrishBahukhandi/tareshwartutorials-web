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
