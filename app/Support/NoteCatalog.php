<?php

namespace App\Support;

use App\Models\FreeResource;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class NoteCatalog
{
    private const KEY = 'notes.catalog.v2';

    /** @return Collection<int, FreeResource> */
    public static function all(): Collection
    {
        $rows = Cache::remember(self::KEY, 300, function (): array {
            return FreeResource::publishedNotes()
                ->get(['id', 'title', 'class_level', 'subject', 'chapter', 'updated_at', 'download_count', 'view_count'])
                ->sortBy([
                    ['class_level', 'asc'],
                    ['subject', 'asc'],
                    fn (FreeResource $a, FreeResource $b): int => strnatcasecmp($a->chapter ?? '', $b->chapter ?? ''),
                    ['id', 'asc'],
                ])->values()->map(fn (FreeResource $note): array => $note->getAttributes())->all();
        });

        return FreeResource::hydrate($rows);
    }

    public static function forget(): void
    {
        Cache::forget(self::KEY);
    }
}
