<?php

namespace Database\Seeders;

use App\Models\FreeResource;
use App\Support\BundledChapters;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ChapterNotesSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            foreach (BundledChapters::catalog() as $id => $chapter) {
                $note = FreeResource::firstOrCreate(['id' => $id], [
                    ...Arr::only($chapter, ['title', 'class_level', 'subject', 'chapter', 'description', 'file_path']),
                    'type' => 'note',
                    'is_published' => true,
                ]);

                if (! BundledChapters::matches($note)) {
                    throw new RuntimeException("Note ID {$id} already belongs to another resource.");
                }

                if (isset($chapter['slug'])) {
                    $note->fill([
                        'chapter' => $chapter['chapter'],
                        'description' => $note->description ?: $chapter['description'],
                    ]);
                    if ($note->isDirty()) {
                        $note->save();
                    }
                }
            }

            if (DB::getDriverName() === 'pgsql') {
                DB::statement(<<<'SQL'
                    SELECT setval(pg_get_serial_sequence('free_resources', 'id'),
                        GREATEST((SELECT MAX(id) FROM free_resources),
                            pg_sequence_last_value(pg_get_serial_sequence('free_resources', 'id')::regclass)))
                    SQL);
            }
        });
    }
}
