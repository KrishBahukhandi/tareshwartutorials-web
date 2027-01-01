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
        $schema->create('practice_students', function (Blueprint $table): void {
            $table->id();
            $table->string('google_subject')->unique();
            $table->timestampTz('created_at');
        });
        $schema->table('practice_results', function (Blueprint $table): void {
            $table->foreignId('student_id')->nullable()->constrained('practice_students')->cascadeOnDelete();
            $table->index(['student_id', 'completed_at', 'attempt_id'], 'practice_result_student_index');
        });
    }

    public function down(): void
    {
        $schema = Schema::connection($this->connection);
        $schema->table('practice_results', function (Blueprint $table): void {
            $table->dropIndex('practice_result_student_index');
            $table->dropConstrainedForeignId('student_id');
        });
        $schema->dropIfExists('practice_students');
    }
};
