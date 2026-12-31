<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'supabase_progress';

    public function up(): void
    {
        $schema = Schema::connection($this->connection);
        $schema->create('assignments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('subject_id')->constrained();
            $table->foreignId('chapter_id')->nullable()->index()->constrained();
            $table->string('slug');
            $table->string('title');
            $table->enum('difficulty', ['easy', 'medium', 'hard']);
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->unique(['subject_id', 'slug']);
            $table->timestampsTz();
        });
        $schema->create('assignment_versions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('assignment_id')->constrained();
            $table->unsignedInteger('version');
            $table->jsonb('snapshot')->nullable();
            $table->timestampTz('published_at')->nullable();
            $table->unique(['assignment_id', 'version']);
            $table->timestampsTz();
        });
        $schema->create('questions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('chapter_id')->index()->constrained();
            $table->enum('difficulty', ['easy', 'medium', 'hard']);
            $table->text('prompt');
            $table->text('passage')->nullable();
            $table->string('topic')->nullable();
            $table->enum('correct_option', ['A', 'B', 'C', 'D']);
            $table->text('solution')->nullable();
            $table->text('reasoning');
            $table->timestampsTz();
        });
        $schema->create('question_options', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('question_id')->constrained();
            $table->enum('label', ['A', 'B', 'C', 'D']);
            $table->text('content');
            $table->unique(['question_id', 'label']);
        });
        $schema->create('assignment_questions', function (Blueprint $table): void {
            $table->foreignId('assignment_version_id')->constrained();
            $table->foreignId('question_id')->index()->constrained();
            $table->unsignedInteger('position');
            $table->primary(['assignment_version_id', 'question_id']);
            $table->unique(['assignment_version_id', 'position']);
        });
        $schema->create('imports', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('admin_id')->index()->constrained();
            $table->foreignId('assignment_id')->index()->constrained();
            $table->string('status');
            $table->unsignedInteger('row_count');
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        foreach (['imports', 'assignment_questions', 'question_options', 'questions', 'assignment_versions', 'assignments'] as $table) {
            Schema::connection($this->connection)->dropIfExists($table);
        }
    }
};
