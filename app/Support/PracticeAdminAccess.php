<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class PracticeAdminAccess
{
    public function verifiedEmail(string $assertion): ?string
    {
        $team = config('practice.access_team');
        $audience = config('practice.access_audience');
        $owner = strtolower(trim((string) config('practice.owner_email')));
        if (! filter_var($owner, FILTER_VALIDATE_EMAIL) || ! is_string($team)
            || ! preg_match('/^[a-z0-9-]{1,63}$/D', $team) || ! is_string($audience) || blank($audience)
            || strlen($assertion) > 16384 || substr_count($assertion, '.') !== 2) {
            return null;
        }

        [$header, $payload, $signature] = explode('.', $assertion);
        $metadata = json_decode($this->decode($header), true, 8, JSON_THROW_ON_ERROR);
        $issuer = "https://{$team}.cloudflareaccess.com";
        $keyId = $metadata['kid'] ?? null;
        if (($metadata['alg'] ?? null) !== 'RS256' || ! is_string($keyId) || blank($keyId) || isset($metadata['crit'])) {
            return null;
        }

        $certificates = Cache::remember('practice.access.certs.'.$team, 300, fn (): array => Http::acceptJson()
            ->withoutRedirecting()->connectTimeout(2)->timeout(4)
            ->get($issuer.'/cdn-cgi/access/certs')->throw()->json('public_certs'));
        $certificate = collect($certificates)->firstWhere('kid', '===', $keyId)['cert'] ?? null;
        if (! is_string($certificate) || openssl_verify($header.'.'.$payload, $this->decode($signature), $certificate, OPENSSL_ALGO_SHA256) !== 1) {
            return null;
        }

        $claims = json_decode($this->decode($payload), true, 16, JSON_THROW_ON_ERROR);
        $now = now()->timestamp;
        if (($claims['iss'] ?? null) !== $issuer || ($claims['type'] ?? null) !== 'app'
            || ! is_array($claims['aud'] ?? null) || ! in_array($audience, $claims['aud'], true)
            || ! is_string($claims['sub'] ?? null) || blank($claims['sub'])
            || ! is_int($claims['exp'] ?? null) || $claims['exp'] <= $now
            || ! is_int($claims['iat'] ?? null) || $claims['iat'] > $now || $claims['exp'] - $claims['iat'] > 3600
            || ! is_int($claims['nbf'] ?? null) || $claims['nbf'] > $now
            || ! is_string($claims['email'] ?? null) || strtolower($claims['email']) !== $owner) {
            return null;
        }

        return $owner;
    }

    private function decode(string $value): string
    {
        if (! preg_match('/^[a-zA-Z0-9_-]+$/D', $value)) {
            throw new \UnexpectedValueException;
        }

        return base64_decode(strtr($value, '-_', '+/'), true) ?: '';
    }
}
