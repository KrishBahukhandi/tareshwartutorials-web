<?php

use App\Support\PracticeProgress;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    setUpPracticeAdminDatabase();
    config(['practice.google_client_id' => 'google-fixture-client', 'practice.google_client_secret' => 'fixture-secret']);
    [$this->assignment, $this->biology] = publishPracticeFixture('biology', 'ecosystem-hard');
    $this->db = DB::connection('supabase_progress');
    $this->progress = route('practice.progress');
    $this->correct = array_column($this->biology['questions'], 'answer');
    Http::fake([
        'https://oauth2.googleapis.com/token' => Http::response(['access_token' => 'google-fixture-access']),
        'https://openidconnect.googleapis.com/v1/userinfo' => fn () => Http::response(['sub' => $this->googleSubject, 'email' => 'unused@example.test']),
    ]);

    $this->login = function (string $subject): void {
        $this->googleSubject = $subject;
        $signIn = $this->post(route('practice.google.sign-in'))->assertRedirect();
        parse_str(parse_url($signIn->headers->get('Location'), PHP_URL_QUERY), $query);
        expect($query)->toMatchArray([
            'client_id' => 'google-fixture-client', 'redirect_uri' => route('practice.google.callback'),
            'response_type' => 'code', 'code_challenge_method' => 'S256', 'scope' => 'openid email',
        ])->and($query)->not->toHaveKey('client_secret');

        $sessionId = session()->getId();
        $this->get(route('practice.google.callback', ['state' => $query['state'], 'code' => 'fixture-code']))
            ->assertRedirect($this->progress)->assertSessionHas('practice.student_id')
            ->assertSessionMissing('practice.google')->assertSessionMissing('practice.attempt');
        expect(session()->getId())->not->toBe($sessionId);
        Http::assertSent(function (Request $request) use ($query): bool {
            $verifier = $request['code_verifier'] ?? null;

            return $request->url() === 'https://oauth2.googleapis.com/token' && is_string($verifier)
                && rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=') === $query['code_challenge'];
        });
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://openidconnect.googleapis.com/v1/userinfo'
            && $request->hasHeader('Authorization', 'Bearer google-fixture-access'));
    };
});

test('Biology progress imports once and syncs to a second device for the same account', function () {
    $this->get($this->progress)->assertOk()->assertSee('Sign in with Google');
    $this->post($this->assignment, ['delivery' => 'screen', 'version' => 2])->assertRedirect();
    $attempt = route('practice.attempt.submit', session('practice.attempt.id'));
    $submit = $this->post($attempt, ['answers' => $this->correct])->assertRedirect()->assertCookie(PracticeProgress::COOKIE);
    $guestCookie = $submit->getCookie(PracticeProgress::COOKIE, false)->getValue();
    $this->withUnencryptedCookie(PracticeProgress::COOKIE, $guestCookie);
    $this->get($this->progress)->assertOk()->assertSee($this->biology['title']);
    $this->post(route('practice.progress.import'), ['confirm_import' => '1'])->assertForbidden();

    ($this->login)('biology-student');
    $owner = session('practice.student_id');
    $this->get($this->progress)->assertOk()->assertSee('Import scores from this browser')->assertSee('Your account has no saved scores yet.');
    $this->post(route('practice.progress.import'))->assertRedirect($this->progress)->assertSessionHasErrors('account');
    expect($this->db->table('practice_results')->whereNull('student_id')->count())->toBe(1);
    $this->post(route('practice.progress.import'), ['confirm_import' => '1'])
        ->assertRedirect($this->progress)->assertSessionHas('practice_account_status', 'Imported 1 score from this browser.');
    $this->post(route('practice.progress.import'), ['confirm_import' => '1'])
        ->assertSessionHas('practice_account_status', 'There are no guest scores to import from this browser.');
    expect($this->db->table('practice_results')->count())->toBe(1);
    $this->assertDatabaseHas('practice_results', ['student_id' => $owner, 'subject_slug' => 'biology'], 'supabase_progress');

    $this->post(route('practice.progress.sign-out'))->assertRedirect($this->progress)->assertSessionMissing('practice.student_id');
    $this->get($this->progress)->assertOk()->assertDontSee($this->biology['title']);

    $this->withUnencryptedCookie(PracticeProgress::COOKIE, '');
    $this->get($this->progress)->assertOk()->assertDontSee($this->biology['title']);
    ($this->login)('biology-student');
    expect(session('practice.student_id'))->toBe($owner);
    $this->get($this->progress)->assertOk()->assertSee($this->biology['title'])->assertSee('100%')->assertDontSee('Import scores from this browser');
    $this->post($this->assignment, ['delivery' => 'screen', 'version' => 2])->assertRedirect();
    $attempt = route('practice.attempt.submit', session('practice.attempt.id'));
    $this->post($attempt, ['answers' => $this->correct])->assertRedirect()->assertCookieMissing(PracticeProgress::COOKIE);
    expect($this->db->table('practice_results')->where('student_id', $owner)->count())->toBe(2);
    $this->post(route('practice.progress.sign-out'))->assertRedirect();
    $this->get($attempt)->assertNotFound();

    ($this->login)('another-biology-student');
    $this->get($this->progress)->assertOk()->assertDontSee($this->biology['title']);
    $this->withUnencryptedCookie(PracticeProgress::COOKIE, $guestCookie);
    $this->post(route('practice.progress.import'), ['confirm_import' => true])
        ->assertSessionHas('practice_account_status', 'There are no guest scores to import from this browser.');
    expect($this->db->table('practice_students')->count())->toBe(2);
    $this->assertDatabaseMissing('practice_results', ['student_id' => session('practice.student_id')], 'supabase_progress');
    expect(array_keys((array) $this->db->table('practice_students')->first()))->toBe(['id', 'google_subject', 'created_at']);
});

test('Google callback rejects missing, expired and mismatched sessions before contacting Google', function () {
    Http::fake();
    $callback = route('practice.google.callback');
    $this->get($callback.'?state=unknown&code=something')->assertRedirect($this->progress)->assertSessionMissing('practice.student_id');
    $this->post(route('practice.google.sign-in'))->assertRedirect();
    $this->get($callback.'?state=wrong&code=something')->assertSessionHasErrors('account')->assertSessionMissing('practice.student_id');
    $flow = session('practice.google');
    $this->travel(11)->minutes();
    $this->get(route('practice.google.callback', ['state' => $flow['state'], 'code' => 'expired']))
        ->assertSessionHasErrors('account')->assertSessionMissing('practice.student_id');
    Http::assertNothingSent();
});

test('callback state is single use and guest practice remains open when Google is disabled', function () {
    ($this->login)('biology-student');
    Http::fake();
    $this->get(route('practice.google.callback', ['state' => 'old', 'code' => 'fixture-code']))->assertSessionHasErrors('account');
    Http::assertNothingSent();
    $this->post(route('practice.progress.sign-out'))->assertRedirect();
    config(['practice.google_client_secret' => null]);
    $this->post(route('practice.google.sign-in'))->assertNotFound();
    $this->get($this->progress)->assertOk()->assertDontSee('Sign in with Google');
    $this->post($this->assignment, ['delivery' => 'screen', 'version' => 2])->assertRedirect();
    $this->post(route('practice.attempt.submit', session('practice.attempt.id')), ['answers' => $this->correct])
        ->assertRedirect()->assertCookie(PracticeProgress::COOKIE);
    expect($this->db->table('practice_results')->whereNull('student_id')->count())->toBe(1);
});
