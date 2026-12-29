<?php

namespace App\Models;

use App\Support\BundledChapters;
use App\Support\NoteCatalog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FreeResource extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'type',
        'class_level',
        'subject',
        'chapter',
        'board',
        'year',
        'file_path',
        'thumbnail',
        'download_count',
        'view_count',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'download_count' => 'integer',
            'view_count' => 'integer',
            'year' => 'integer',
        ];
    }

    /**
     * NCERT subjects grouped by class — single source of truth.
     *
     * @return array<string, array<string, string[]>>
     */
    public static function ncertSubjectsByClass(): array
    {
        return [
            '10' => [
                'Science & Maths' => ['Mathematics', 'Science'],
                'Social Science' => ['History', 'Geography', 'Political Science', 'Economics'],
                'Languages' => ['English', 'Hindi', 'Sanskrit'],
            ],
            '11' => [
                'Science' => ['Physics', 'Chemistry', 'Mathematics', 'Biology'],
                'Commerce' => ['Business Studies', 'Accountancy', 'Economics'],
                'Humanities' => ['History', 'Geography', 'Political Science'],
                'Languages' => ['English', 'Hindi'],
            ],
            '12' => [
                'Science' => ['Physics', 'Chemistry', 'Mathematics', 'Biology'],
                'Commerce' => ['Business Studies', 'Accountancy', 'Economics'],
                'Humanities' => ['History', 'Geography', 'Political Science'],
                'Languages' => ['English', 'Hindi'],
            ],
        ];
    }

    /**
     * Flat list of all subjects for a given class.
     *
     * @return string[]
     */
    public static function subjectsForClass(string $class): array
    {
        $groups = static::ncertSubjectsByClass()[$class] ?? [];

        return collect($groups)->flatten()->unique()->values()->all();
    }

    protected static function booted(): void
    {
        static::saved(fn () => NoteCatalog::forget());
        static::deleted(fn () => NoteCatalog::forget());
    }

    public function scopeNotes(Builder $query): Builder
    {
        return $query->where('type', 'note');
    }

    public function scopePublishedNotes(Builder $query): Builder
    {
        return $query->notes()->where('is_published', true);
    }

    public function isPublishedNote(): bool
    {
        return $this->type === 'note' && $this->is_published;
    }

    public function displayTitle(): string
    {
        return preg_replace('/\s*\(Class '.preg_quote($this->class_level, '/').'\)$/i', '', $this->title);
    }

    public function chapterSlug(): ?string
    {
        return BundledChapters::matches($this)
            ? (BundledChapters::catalog()[$this->getKey()]['slug'] ?? null)
            : null;
    }

    /** Human-readable class label. */
    public function classLabel(): string
    {
        return 'Class '.$this->class_level;
    }

    /** Storage URL for the PDF. */
    public function fileUrl(): string
    {
        return \Storage::disk(config('filesystems.public_files'))->url($this->file_path);
    }
}
