<?php

namespace App\Http\Middleware;

use App\Support\PracticeAdminAccess;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class RequirePracticeAdmin
{
    public function __construct(private readonly PracticeAdminAccess $access) {}

    /** @param Closure(Request): Response $next */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->isSecure() && $request->headers->get('host') === config('practice.admin_host'), 404);

        $started = hrtime(true);
        try {
            $database = DB::connection('supabase_progress');
            $queryBaseline = $database->totalQueryDuration();
            $admin = $this->authenticate($request);
        } catch (Throwable) {
            $admin = null;
        }
        abort_unless($admin, 404);

        $authenticatedAt = hrtime(true);
        $request->attributes->set('practice_admin', $admin);
        URL::useAssetOrigin('https://'.config('practice.admin_host'));
        try {
            $response = $next($request);
        } finally {
            URL::useAssetOrigin(config('app.asset_url'));
        }
        $response->headers->set('Server-Timing', sprintf('auth;dur=%.1F, db;dur=%.1F, page;dur=%.1F',
            ($authenticatedAt - $started) / 1e6, $database->totalQueryDuration() - $queryBaseline,
            (hrtime(true) - $authenticatedAt) / 1e6));
        $response->headers->set('Cache-Control', 'private, no-store');
        $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        $response->headers->set('Referrer-Policy', 'no-referrer');
        $response->headers->set('Content-Security-Policy', "default-src 'self'; frame-ancestors 'none'; base-uri 'none'; form-action 'self'");

        return $response;
    }

    private function authenticate(Request $request): ?object
    {
        $assertion = (string) $request->header('Cf-Access-Jwt-Assertion');
        $email = $this->access->verifiedEmail($assertion);
        if ($email === null || blank(config('database.connections.supabase_progress.url'))) {
            return null;
        }

        $db = DB::connection('supabase_progress');
        if ($db->getConfig('search_path') !== 'practice'
            || ! in_array($db->getConfig('sslmode'), ['require', 'verify-ca', 'verify-full'], true)) {
            return null;
        }

        $admin = $db->table('admins')->where(['email' => $email, 'active' => true])->first(['id', 'email']);
        if (! $admin) {
            return null;
        }

        $session = $request->session();
        $fingerprint = hash('sha256', $assertion);
        if ($session->get('practice_admin.assertion') !== $fingerprint) {
            $db->transaction(function () use ($db, $admin): void {
                $db->table('admins')->where('id', $admin->id)->update(['last_login_at' => now()]);
                $db->table('activity_logs')->insert(['admin_id' => $admin->id, 'action' => 'sign_in']);
            });
            $session->regenerate(true);
            $session->put('practice_admin.assertion', $fingerprint);
        }

        return $admin;
    }
}
