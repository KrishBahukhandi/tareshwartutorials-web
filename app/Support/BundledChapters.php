<?php

namespace App\Support;

use App\Models\FreeResource;

class BundledChapters
{
    /**
     * @return array<int, array{title: string, class_level: string, subject: string, chapter: string, file_path: string, description?: string, slug?: string, curriculum_label?: string}>
     */
    public static function catalog(): array
    {
        return once(fn (): array => json_decode(
            file_get_contents(resource_path('revision/catalog.json')),
            true,
            flags: JSON_THROW_ON_ERROR,
        ));
    }

    /** @return array<string, array{coverage: string, gaps: string, source: string}> */
    public static function syllabus(string $classLevel): array
    {
        if (! in_array($classLevel, ['11', '12'], true)) {
            return [];
        }

        return once(fn (): array => json_decode(
            file_get_contents(resource_path("revision/class-{$classLevel}-syllabus.json")),
            true,
            flags: JSON_THROW_ON_ERROR,
        ));
    }

    public static function matches(FreeResource $note): bool
    {
        $entry = self::catalog()[$note->getKey()] ?? null;

        return $entry !== null
            && $note->type === 'note'
            && $note->class_level === $entry['class_level']
            && $note->subject === $entry['subject']
            && $note->displayTitle() === $entry['title'];
    }
}
