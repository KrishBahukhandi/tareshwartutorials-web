<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Command\Command;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('practice:check-database', function (): int {
    if (blank(config('database.connections.supabase_progress.url'))) {
        $this->error('Supabase progress database URL is missing.');

        return Command::FAILURE;
    }

    try {
        $connection = DB::connection('supabase_progress');
        $encryptedModes = ['require', 'verify-ca', 'verify-full'];
        if (! in_array($connection->getConfig('sslmode'), $encryptedModes, true)) {
            $this->error('Supabase progress database requires SSL.');

            return Command::FAILURE;
        }

        $connection->selectOne('SELECT 1');
    } catch (Throwable) {
        $this->error('Supabase progress database connection failed.');

        return Command::FAILURE;
    }

    $this->info('Supabase progress database connection verified.');

    return Command::SUCCESS;
})->purpose('Run a read-only connectivity check for the practice database');
