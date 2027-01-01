<?php

namespace App\Support;

use Illuminate\Database\Connection;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class PracticePublications
{
    public static function listing(): Builder
    {
        $db = self::connection();

        return $db->table('assignments as a')
            ->join('subjects as s', 's.id', '=', 'a.subject_id')
            ->join('classes as c', 'c.id', '=', 's.class_id')
            ->leftJoin('chapters as ch', 'ch.id', '=', 'a.chapter_id')
            ->join('assignment_versions as v', 'v.assignment_id', '=', 'a.id')
            ->where('a.status', 'published')->whereNotNull('v.published_at')->whereNotNull('v.snapshot')
            ->where('v.version', $db->table('assignment_versions')->whereColumn('assignment_id', 'a.id')->selectRaw('max(version)'))
            ->select(['a.id', 'a.title', 'a.difficulty', 's.slug as subject_slug', 's.name as subject',
                'c.name as school_class', 'c.slug as class_slug', 'ch.number', 'ch.title as chapter', 'ch.slug as chapter_slug',
                'v.version', 'v.snapshot->question_count as question_count'])
            ->orderByDesc('v.published_at')->orderByDesc('v.id');
    }

    /** @return Collection<int, object> */
    public function options(): Collection
    {
        return self::connection()->table('classes as c')->leftJoin('subjects as s', 's.class_id', '=', 'c.id')
            ->orderBy('c.name')->orderBy('s.name')
            ->get(['c.slug as class_slug', 'c.name as class_name', 's.id as subject_id', 's.slug as subject_slug', 's.name as subject_name'])
            ->each(function (object $row): void {
                $row->class_level = self::classLevel($row->class_slug);
            });
    }

    public function chapters(int $subjectId): Builder
    {
        return self::connection()->table('chapters')->where('subject_id', $subjectId)
            ->select(['id', 'number', 'title', 'slug'])->orderBy('number');
    }

    public function forSelection(int $subjectId, ?int $chapterId): Builder
    {
        return self::listing()->where('a.subject_id', $subjectId)->where('a.chapter_id', $chapterId);
    }

    private static function connection(): Connection
    {
        $db = DB::connection('supabase_progress');
        if ($db->getConfig('search_path') !== 'practice'
            || ! in_array($db->getConfig('sslmode'), ['require', 'verify-ca', 'verify-full'], true)) {
            throw new RuntimeException('Invalid practice database configuration.');
        }

        return $db;
    }

    /** @return array{publication:int,version:int,classLevel:string,className:string,subject:string,subjectName:string,chapterSlug:?string,test:array<string,mixed>} */
    public function find(int $id): array
    {
        abort_if(blank(config('database.connections.supabase_progress.url')), 404);
        try {
            $row = self::listing()->addSelect('v.snapshot')->where('a.id', $id)->first();
            $test = $row ? json_decode($row->snapshot, true, flags: JSON_THROW_ON_ERROR) : null;
        } catch (Throwable $exception) {
            Log::warning('Published practice test unavailable.', ['type' => $exception::class]);
            abort(503);
        }
        abort_if(empty($test['questions']), 404);

        return [
            'publication' => $id, 'version' => (int) $row->version,
            'classLevel' => self::classLevel($row->class_slug), 'className' => $row->school_class,
            'subject' => $row->subject_slug, 'subjectName' => $row->subject, 'chapterSlug' => $row->chapter_slug,
            'test' => [...$test, 'section' => $row->chapter, 'note_id' => null],
        ];
    }

    public static function classLevel(string $slug): string
    {
        return preg_match('/^class-([0-9]+)$/', $slug, $matches) ? $matches[1] : 'group-'.$slug;
    }
}
