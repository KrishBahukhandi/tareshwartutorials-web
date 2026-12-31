<?php

namespace App\Support;

use Illuminate\Support\Str;

class PracticeCatalog
{
    /** @var array<string, string> */
    public const SUBJECTS = [
        'history' => 'History',
        'physics' => 'Physics',
        'chemistry' => 'Chemistry',
        'mathematics' => 'Mathematics',
        'biology' => 'Biology',
        'accountancy' => 'Accountancy',
        'business-studies' => 'Business Studies',
        'economics' => 'Economics',
        'political-science' => 'Political Science',
        'geography' => 'Geography',
        'english' => 'English',
        'hindi' => 'Hindi',
    ];

    public const FULL_SYLLABUS = 'full-syllabus';

    private const ACCOUNTANCY_OPTIONS = [
        'financial-statements' => 'Financial Statement Analysis',
        'computerised-accounting' => 'Computerised Accounting',
    ];

    /**
     * @return array<string, array{title: string, note_id: int|null, mode: 'chapter'|'full', section: string|null, questions: list<array{prompt: string, options: list<string>, answer: int, explanation: string, passage?: string}>}>
     */
    public static function assignments(string $subject): array
    {
        abort_unless(isset(self::SUBJECTS[$subject]), 404);

        return once(function () use ($subject): array {
            $chapters = json_decode(
                file_get_contents(resource_path("practice/class-12-{$subject}.json")),
                true,
                flags: JSON_THROW_ON_ERROR,
            );
            $assignments = [];
            $questionsByTrack = ['' => []];
            $options = $subject === 'accountancy' ? self::ACCOUNTANCY_OPTIONS : ['' => null];

            foreach ($chapters as $chapter) {
                $track = $chapter['track'] ?? '';
                $assignments[$chapter['slug'] ?? Str::slug($chapter['title'])] = [
                    'title' => $chapter['title'],
                    'note_id' => $chapter['note_id'],
                    'mode' => 'chapter',
                    'section' => $subject === 'accountancy' ? ($options[$track] ?? 'Part A') : ($chapter['section'] ?? null),
                    'questions' => $chapter['questions'],
                ];
                $questionsByTrack[$track] ??= [];
                array_push($questionsByTrack[$track], ...array_slice($chapter['questions'], 0, 2));
            }

            foreach ($options as $track => $label) {
                $key = $track === '' ? self::FULL_SYLLABUS : self::FULL_SYLLABUS.'-'.$track;
                $assignments[$key] = [
                    'title' => $label ? 'Full-syllabus practice test · '.$label : 'Full-syllabus practice test',
                    'note_id' => null,
                    'mode' => 'full',
                    'section' => null,
                    'questions' => $track === '' ? $questionsByTrack[''] : [...$questionsByTrack[''], ...$questionsByTrack[$track]],
                ];
            }

            return $assignments;
        });
    }
}
