<?php

namespace App\Console\Commands;

use App\Support\PracticeCatalog;
use Database\Seeders\PracticeBiologySeeder;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

#[Signature('practice:prepare-admin')]
#[Description('Prepare only the private practice schema and the Class 12 Biology pilot')]
class PreparePracticeAdmin extends Command
{
    public function handle(PracticeBiologySeeder $biology): int
    {
        try {
            $db = DB::connection('supabase_progress');
            if (! $this->intendedConnection($db)) {
                $this->error('Practice setup skipped. Check the project, schema and SSL settings.');

                return self::FAILURE;
            }

            $db->transaction(function () use ($db, $biology): void {
                $db->statement("SET LOCAL lock_timeout = '5s'");
                $db->selectOne("SELECT pg_advisory_xact_lock(hashtext('tareshwar:practice:setup'))");
                if ($db->scalar("SELECT to_regnamespace('practice') IS NOT NULL")
                    && ! $db->scalar("SELECT to_regclass('practice.admins') IS NOT NULL")) {
                    throw new RuntimeException;
                }
                $db->statement('CREATE SCHEMA IF NOT EXISTS practice');
                $db->statement('REVOKE ALL ON SCHEMA practice FROM PUBLIC, anon, authenticated, service_role');
                if ($db->scalar('SELECT current_schema()') !== 'practice') {
                    throw new RuntimeException;
                }

                $result = $this->callSilent('migrate', [
                    '--database' => 'supabase_progress',
                    '--path' => ['database/migrations/practice'],
                    '--force' => true,
                ]);
                if ($result !== self::SUCCESS) {
                    throw new RuntimeException;
                }

                $this->secureTables($db);
                $biology->run();
                $this->provisionOwner($db);
                $chapterCount = $db->table('chapters')->join('subjects', 'subjects.id', '=', 'chapters.subject_id')
                    ->join('classes', 'classes.id', '=', 'subjects.class_id')
                    ->where('classes.slug', 'class-12')->where('subjects.slug', 'biology')
                    ->whereIn('chapters.slug', PracticeCatalog::biologyChapterSlugs())->count();
                if ($chapterCount !== 13) {
                    throw new RuntimeException;
                }
            });
        } catch (Throwable) {
            $this->error('Practice setup failed. No credentials or database details logged.');

            return self::FAILURE;
        }

        $this->info('Private practice schema verified. Class 12 Biology verified (13 chapters).');

        return self::SUCCESS;
    }

    private function intendedConnection(Connection $db): bool
    {
        $host = (string) $db->getConfig('host');
        $project = 'fpuzbcehtoljadawepxv';

        return filled(config('database.connections.supabase_progress.url'))
            && $db->getDriverName() === 'pgsql'
            && $db->getConfig('search_path') === 'practice'
            && in_array($db->getConfig('sslmode'), ['require', 'verify-ca', 'verify-full'], true)
            && ($host === "db.{$project}.supabase.co"
                || (str_ends_with($host, '.pooler.supabase.com') && str_ends_with((string) $db->getConfig('username'), '.'.$project))
                || (app()->isLocal() && str_starts_with($host, '/')));
    }

    private function secureTables(Connection $db): void
    {
        $db->statement('REVOKE ALL ON ALL TABLES IN SCHEMA practice FROM PUBLIC, anon, authenticated, service_role');
        $db->statement('REVOKE ALL ON ALL SEQUENCES IN SCHEMA practice FROM PUBLIC, anon, authenticated, service_role');
        foreach (['admins', 'activity_logs', 'classes', 'subjects', 'chapters', 'assignments', 'assignment_versions', 'questions', 'question_options', 'assignment_questions', 'imports', 'practice_results', 'migrations'] as $table) {
            $db->statement("ALTER TABLE practice.{$table} ENABLE ROW LEVEL SECURITY");
        }
    }

    private function provisionOwner(Connection $db): void
    {
        $email = strtolower(trim((string) config('practice.owner_email')));
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $db->table('admins')->insertOrIgnore([
                'email' => $email, 'active' => true, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }
}
