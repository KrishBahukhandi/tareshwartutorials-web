<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Support\PracticeProgress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class PracticeStudentController extends Controller
{
    public function signIn(Request $request, PracticeProgress $progress): RedirectResponse
    {
        abort_unless($progress->googleEnabled(), 404);
        if ($progress->studentId($request) !== null) {
            return $this->backToProgress();
        }

        $state = Str::random(48);
        $verifier = Str::random(64);
        $request->session()->put('practice.google', [
            'state' => $state, 'verifier' => $verifier, 'expires' => now()->addMinutes(10)->timestamp,
        ]);

        $parameters = http_build_query([
            'client_id' => config('practice.google_client_id'),
            'redirect_uri' => route('practice.google.callback'),
            'response_type' => 'code',
            'scope' => 'openid email',
            'state' => $state,
            'code_challenge_method' => 'S256',
            'code_challenge' => rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '='),
            'prompt' => 'select_account',
        ], encoding_type: PHP_QUERY_RFC3986);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.$parameters)
            ->header('Cache-Control', 'private, no-store');
    }

    public function callback(Request $request, PracticeProgress $progress): RedirectResponse
    {
        abort_unless($progress->googleEnabled(), 404);
        $flow = $request->session()->get('practice.google');
        $state = $request->query('state');
        if (! is_array($flow) || ! is_string($state) || ! hash_equals($flow['state'], $state)
            || $flow['expires'] <= now()->timestamp) {
            return $this->backToProgress()->withErrors(['account' => 'This sign-in link expired or was opened in a different browser. Start sign-in again.']);
        }

        $request->session()->forget('practice.google');
        $code = $request->query('code');
        if (! is_string($code) || $code === '' || strlen($code) > 4096) {
            return $this->backToProgress()->withErrors(['account' => 'Google sign-in was cancelled or could not be completed.']);
        }

        try {
            $token = Http::asForm()->acceptJson()->withoutRedirecting()->connectTimeout(3)->timeout(8)
                ->post('https://oauth2.googleapis.com/token', [
                    'grant_type' => 'authorization_code',
                    'code' => $code,
                    'client_id' => config('practice.google_client_id'),
                    'client_secret' => config('practice.google_client_secret'),
                    'redirect_uri' => route('practice.google.callback'),
                    'code_verifier' => $flow['verifier'],
                ])->throw()->json('access_token');
            if (! is_string($token) || $token === '') {
                throw new RuntimeException('Google did not return an access token.');
            }

            // Obtain identity directly from Google using the token exchanged by this server.
            $subject = Http::withToken($token)->acceptJson()->withoutRedirecting()->connectTimeout(3)->timeout(8)
                ->get('https://openidconnect.googleapis.com/v1/userinfo')->throw()->json('sub');
            if (! is_string($subject) || ! preg_match('/\A[\x21-\x7E]{1,255}\z/', $subject)) {
                throw new RuntimeException('Google did not return an account identifier.');
            }

            $student = $progress->googleStudent($subject);
        } catch (Throwable $exception) {
            Log::warning('Practice Google sign-in failed.', ['type' => $exception::class]);

            return $this->backToProgress()->withErrors(['account' => 'Google sign-in is temporarily unavailable. You can continue practising as a guest.']);
        }

        $request->session()->forget('practice.attempt');
        $request->session()->regenerate(true);
        $request->session()->put('practice.student_id', $student);

        return $this->backToProgress();
    }

    public function import(Request $request, PracticeProgress $progress): RedirectResponse
    {
        $student = $progress->studentId($request) ?? abort(403);
        if (! $request->boolean('confirm_import')) {
            return $this->backToProgress()->withErrors(['account' => 'Confirm that the guest scores on this browser belong to you.']);
        }

        try {
            $browser = $progress->browserToken($request);
            $count = $browser === null ? 0 : $progress->import($student, $browser);
        } catch (Throwable $exception) {
            Log::warning('Practice guest score import failed.', ['type' => $exception::class]);

            return $this->backToProgress()->withErrors(['account' => 'Guest scores could not be imported. Please try again.']);
        }

        $message = $count === 0 ? 'There are no guest scores to import from this browser.'
            : 'Imported '.$count.' '.Str::plural('score', $count).' from this browser.';

        return $this->backToProgress()->with('practice_account_status', $message);
    }

    public function signOut(Request $request): RedirectResponse
    {
        $request->session()->forget(['practice.student_id', 'practice.google', 'practice.attempt']);
        $request->session()->regenerate(true);

        return $this->backToProgress();
    }

    private function backToProgress(): RedirectResponse
    {
        return to_route('practice.progress')->header('Cache-Control', 'private, no-store')
            ->header('Referrer-Policy', 'no-referrer');
    }
}
