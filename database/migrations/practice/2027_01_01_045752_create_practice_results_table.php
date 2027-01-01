<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'supabase_progress';

    public function up(): void
    {
        Schema::connection($this->connection)->create('practice_results', function (Blueprint $table): void {
            $table->uuid('attempt_id')->primary();
            $table->char('browser_hash', 64);
            $table->string('class_level');
            $table->string('class_name');
            $table->string('subject_slug');
            $table->string('subject_name');
            $table->foreignId('assignment_id')->nullable();
            $table->unsignedInteger('assignment_version')->nullable();
            $table->string('test_key');
            $table->string('title');
            $table->enum('mode', ['chapter', 'full']);
            $table->string('difficulty')->nullable();
            $table->unsignedInteger('score');
            $table->unsignedInteger('total');
            $table->timestampTz('completed_at');
            $table->foreign(['assignment_id', 'assignment_version'], 'practice_result_version_fk')
                ->references(['assignment_id', 'version'])->on('assignment_versions');
            $table->index(['browser_hash', 'completed_at', 'attempt_id'], 'practice_result_history_index');
            $table->index(['class_level', 'subject_slug', 'completed_at', 'attempt_id'], 'practice_result_report_index');
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('practice_results');
    }
};
