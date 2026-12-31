<?php

namespace Database\Seeders;

use App\Support\PracticeCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PracticeBiologySeeder extends Seeder
{
    public function run(): void
    {
        $db = DB::connection('supabase_progress');
        $timestamps = ['created_at' => now(), 'updated_at' => now()];
        $db->table('classes')->insertOrIgnore(['name' => 'Class 12', 'slug' => 'class-12', ...$timestamps]);
        $classId = $db->table('classes')->where('slug', 'class-12')->value('id');
        $key = ['class_id' => $classId, 'slug' => 'biology'];
        $db->table('subjects')->insertOrIgnore([...$key, 'name' => PracticeCatalog::SUBJECTS['biology'], ...$timestamps]);
        $subjectId = $db->table('subjects')->where($key)->value('id');

        $rows = [];
        foreach (PracticeCatalog::assignments('biology') as $slug => $assignment) {
            if ($assignment['mode'] === 'chapter' && ! isset($assignment['difficulty'])) {
                $rows[] = [
                    'subject_id' => $subjectId,
                    'number' => count($rows) + 1,
                    'title' => $assignment['title'],
                    'slug' => $slug,
                    ...$timestamps,
                ];
            }
        }

        $db->table('chapters')->insertOrIgnore($rows);
    }
}
