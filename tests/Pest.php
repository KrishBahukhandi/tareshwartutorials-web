<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\Support\ArchivedPracticeBank;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind different classes or traits.
|
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function something()
{
    // ..
}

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

function setUpPracticeAdminDatabase(): void
{
    Http::preventStrayRequests();
    config([
        'practice.owner_email' => 'owner@example.test',
        'practice.access_team' => 'school',
        'practice.access_audience' => 'practice-only',
        'database.connections.supabase_progress' => ['driver' => 'sqlite', 'database' => ':memory:', 'url' => 'sqlite:///:memory:', 'search_path' => 'practice', 'sslmode' => 'require'],
    ]);
    DB::purge('supabase_progress');
    foreach (glob(database_path('migrations/practice/*.php')) as $file) {
        (require $file)->up();
    }
}

/** @return array{string, array<string, mixed>} */
function publishPracticeFixture(string $subject, string $slug): array
{
    $archive = ArchivedPracticeBank::assignments($subject)[$slug];
    $db = DB::connection('supabase_progress');
    $db->table('classes')->insertOrIgnore(['name' => 'Class 12', 'slug' => 'class-12']);
    $class = $db->table('classes')->where('slug', 'class-12')->value('id');
    $db->table('subjects')->insertOrIgnore(['class_id' => $class, 'slug' => $subject, 'name' => ArchivedPracticeBank::SUBJECTS[$subject]]);
    $subjectId = $db->table('subjects')->where(['class_id' => $class, 'slug' => $subject])->value('id');
    $chapter = null;
    if ($archive['mode'] === 'chapter') {
        $chapter = $db->table('chapters')->insertGetId([
            'subject_id' => $subjectId, 'number' => 1 + $db->table('chapters')->where('subject_id', $subjectId)->max('number'),
            'slug' => $slug.'-fixture', 'title' => $archive['section'] ?? $archive['title'],
        ]);
    }

    $id = $db->table('assignments')->insertGetId([
        'subject_id' => $subjectId, 'chapter_id' => $chapter, 'slug' => $slug, 'title' => $archive['title'],
        'difficulty' => $archive['difficulty'] ?? 'easy', 'status' => 'published',
    ]);
    $db->table('assignment_versions')->insert([
        'assignment_id' => $id, 'version' => 2, 'published_at' => now(),
        'snapshot' => json_encode([
            'title' => $archive['title'], 'mode' => $archive['mode'], 'difficulty' => $archive['difficulty'] ?? 'easy',
            'question_count' => count($archive['questions']), 'questions' => $archive['questions'],
        ], JSON_THROW_ON_ERROR),
    ]);

    return [route('practice.assignments.show', $id), $archive];
}
