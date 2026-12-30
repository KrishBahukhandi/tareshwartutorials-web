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
    ];

    public const FULL_SYLLABUS = 'full-syllabus';

    /**
     * @return array<string, array{title: string, note_id: int|null, questions: list<array{prompt: string, options: list<string>, answer: int, explanation: string}>}>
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
            $fullQuestions = [];

            foreach ($chapters as $chapter) {
                $assignments[Str::slug($chapter['title'])] = $chapter;
                array_push($fullQuestions, ...array_slice($chapter['questions'], 0, 2));
            }

            $assignments[self::FULL_SYLLABUS] = [
                'title' => 'Full-syllabus practice test',
                'note_id' => null,
                'questions' => $fullQuestions,
            ];

            return $assignments;
        });
    }
}
