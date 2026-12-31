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
        $schema->create('admins', function (Blueprint $table): void {
            $table->id();
            $table->string('email')->unique();
            $table->boolean('active')->default(false);
            $table->timestampTz('last_login_at')->nullable();
            $table->timestampsTz();
        });
        $schema->create('activity_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('admin_id')->index()->constrained();
            $table->string('action');
            $table->timestampTz('created_at')->useCurrent()->index();
        });
        $schema->create('classes', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestampsTz();
        });
        $schema->create('subjects', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('class_id')->constrained();
            $table->string('name');
            $table->string('slug');
            $table->unique(['class_id', 'slug']);
            $table->timestampsTz();
        });
        $schema->create('chapters', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('subject_id')->constrained();
            $table->unsignedSmallInteger('number');
            $table->string('title');
            $table->string('slug');
            $table->unique(['subject_id', 'slug']);
            $table->unique(['subject_id', 'number']);
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        foreach (['chapters', 'subjects', 'classes', 'activity_logs', 'admins'] as $table) {
            Schema::connection($this->connection)->dropIfExists($table);
        }
    }
};
