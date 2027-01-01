<?php

namespace Tests\Support;

use Illuminate\Support\Str;

class ArchivedPracticeBank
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

    public const DIFFICULTIES = [
        'easy' => ['label' => 'Easy', 'description' => 'Recall core ideas and terminology.', 'next' => 'medium'],
        'medium' => ['label' => 'Medium', 'description' => 'Apply concepts to new examples.', 'next' => 'hard'],
        'hard' => ['label' => 'Hard', 'description' => 'Interpret data and connect ideas.', 'next' => null],
    ];

    private const ACCOUNTANCY_OPTIONS = [
        'financial-statements' => 'Financial Statement Analysis',
        'computerised-accounting' => 'Computerised Accounting',
    ];

    private const BIOLOGY_FULL_QUESTIONS_PER_CHAPTER = 3;

    /** @return list<string> */
    public static function biologyChapterSlugs(): array
    {
        return array_keys(array_filter(self::assignments('biology'), fn (array $assignment): bool => $assignment['mode'] === 'chapter' && ! isset($assignment['difficulty'])));
    }

    /**
     * @return array<string, array{title: string, note_id: int|null, mode: 'chapter'|'full', section: string|null, questions: list<array{prompt: string, options: list<string>, answer: int, explanation: string, passage?: string, chapter?: array{slug: string, title: string}}>, topics?: string|null, difficulty?: 'easy'|'medium'|'hard', chapter_slug?: string, chapter_count?: int, next_assignment?: string|null}>
     */
    public static function assignments(string $subject): array
    {
        abort_unless(isset(self::SUBJECTS[$subject]), 404);

        return once(function () use ($subject): array {
            $chapters = json_decode(
                file_get_contents(base_path("tests/Fixtures/practice/class-12-{$subject}.json")),
                true,
                flags: JSON_THROW_ON_ERROR,
            );
            $assignments = [];
            $questionsByTrack = ['' => []];
            $biologyFullQuestions = [];
            $options = $subject === 'accountancy' ? self::ACCOUNTANCY_OPTIONS : ['' => null];

            foreach ($chapters as $chapter) {
                $track = $chapter['track'] ?? '';
                $slug = $chapter['slug'] ?? Str::slug($chapter['title']);
                $baseAssignment = [
                    'title' => $chapter['title'],
                    'note_id' => $chapter['note_id'],
                    'mode' => 'chapter',
                    'section' => $subject === 'accountancy' ? ($options[$track] ?? 'Part A') : ($chapter['section'] ?? null),
                    'questions' => $chapter['questions'],
                    'topics' => $chapter['topics'] ?? null,
                ];
                $assignments[$slug] = $baseAssignment;
                foreach ($chapter['levels'] ?? [] as $difficulty => $questions) {
                    $next = self::DIFFICULTIES[$difficulty]['next'];
                    $assignments[$slug.'-'.$difficulty] = [
                        ...$baseAssignment,
                        'questions' => $questions,
                        'difficulty' => $difficulty,
                        'chapter_slug' => $slug,
                        'next_assignment' => $next ? $slug.'-'.$next : null,
                    ];

                    if ($subject === 'biology') {
                        foreach (array_slice($questions, 0, self::BIOLOGY_FULL_QUESTIONS_PER_CHAPTER) as $question) {
                            $biologyFullQuestions[$difficulty][] = [
                                ...$question,
                                'chapter' => ['slug' => $slug, 'title' => $chapter['title']],
                            ];
                        }
                    }
                }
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

            foreach ($biologyFullQuestions as $difficulty => $questions) {
                $next = self::DIFFICULTIES[$difficulty]['next'];
                $assignments[self::FULL_SYLLABUS.'-'.$difficulty] = [
                    ...$assignments[self::FULL_SYLLABUS],
                    'questions' => $questions,
                    'difficulty' => $difficulty,
                    'chapter_count' => count($chapters),
                    'next_assignment' => $next ? self::FULL_SYLLABUS.'-'.$next : null,
                ];
            }

            return $assignments;
        });
    }
}
