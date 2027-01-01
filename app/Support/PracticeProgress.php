<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class PracticeProgress
{
    public const COOKIE = 'tt_practice_progress';

    public function browserToken(Request $request): ?string
    {
        $value = $request->cookie(self::COOKIE);

        return is_string($value) && preg_match('/\A[a-zA-Z0-9]{64}\z/', $value) ? $value : null;
    }

    /** @param array<string, mixed> $attempt */
    public function save(array $attempt, string $browserToken): bool
    {
        if (blank(config('database.connections.supabase_progress.url'))) {
            return false;
        }

        try {
            $assignment = $attempt['publication'] ?? null;
            $this->results()->insertOrIgnore([
                'attempt_id' => $attempt['id'],
                'browser_hash' => hash('sha256', $browserToken),
                'class_level' => $attempt['classLevel'] ?? '12',
                'class_name' => $attempt['className'] ?? 'Class 12',
                'subject_slug' => $attempt['subject'],
                'subject_name' => $attempt['subjectName'],
                'assignment_id' => $assignment,
                'assignment_version' => $attempt['version'] ?? null,
                'test_key' => $assignment ? "published:{$assignment}" : 'bundled:'.$attempt['assignment'],
                'title' => $attempt['test']['title'],
                'difficulty' => $attempt['test']['difficulty'] ?? null,
                'mode' => $attempt['test']['mode'],
                'score' => $attempt['score'],
                'total' => $attempt['total'],
                'completed_at' => now(),
            ]);

            return true;
        } catch (Throwable $exception) {
            Log::warning('Practice result could not be saved.', ['type' => $exception::class]);

            return false;
        }
    }

    /** @return array<string, mixed> */
    public function history(?string $browserToken): array
    {
        if ($browserToken === null) {
            return ['summary' => null, 'attempts' => null, 'unavailable' => false];
        }

        try {
            $query = $this->results()->where('browser_hash', hash('sha256', $browserToken));

            return [
                'summary' => $this->summary(clone $query),
                'attempts' => $this->recent($query)->simplePaginate(20),
                'unavailable' => false,
            ];
        } catch (Throwable $exception) {
            Log::warning('Practice history unavailable.', ['type' => $exception::class]);

            return ['summary' => null, 'attempts' => null, 'unavailable' => true];
        }
    }

    /** @return array<string, mixed> */
    public function report(string $classLevel, string $subject): array
    {
        $query = $this->results()
            ->when($classLevel !== '', fn (Builder $query) => $query->where('class_level', $classLevel))
            ->when($subject !== '', fn (Builder $query) => $query->where('subject_slug', $subject));
        $topics = $this->results()->distinct()->orderBy('class_name')->orderBy('subject_name')
            ->get(['class_level', 'class_name', 'subject_slug', 'subject_name']);

        return [
            'topics' => $topics,
            'summary' => $this->summary(clone $query),
            'tests' => (clone $query)->select(['class_level', 'class_name', 'subject_slug', 'subject_name', 'test_key', 'title', 'difficulty', 'mode'])
                ->selectRaw('count(*) as completions, avg(score * 100.0 / total) as average')
                ->groupBy('class_level', 'class_name', 'subject_slug', 'subject_name', 'test_key', 'title', 'difficulty', 'mode')
                ->orderByDesc('completions')->orderBy('title')->orderBy('test_key')->orderBy('class_level')->orderBy('subject_slug')->orderBy('class_name')->orderBy('subject_name')
                ->simplePaginate(10, pageName: 'tests')->withQueryString(),
            'attempts' => $this->recent($query)->simplePaginate(20)->withQueryString(),
        ];
    }

    private function summary(Builder $query): object
    {
        return $query->selectRaw('count(*) as completions, avg(score * 100.0 / total) as average, max(score * 100.0 / total) as best')
            ->first();
    }

    private function recent(Builder $query): Builder
    {
        return $query->select(['title', 'class_name', 'subject_name', 'mode', 'difficulty', 'assignment_version', 'score', 'total', 'completed_at'])
            ->orderByDesc('completed_at')->orderByDesc('attempt_id');
    }

    private function results(): Builder
    {
        $db = DB::connection('supabase_progress');
        if (blank(config('database.connections.supabase_progress.url')) || $db->getConfig('search_path') !== 'practice'
            || ! in_array($db->getConfig('sslmode'), ['require', 'verify-ca', 'verify-full'], true)) {
            throw new RuntimeException('Invalid practice database configuration.');
        }

        return $db->table('practice_results');
    }
}
