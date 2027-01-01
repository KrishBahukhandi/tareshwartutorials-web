<?php

namespace App\Support;

use Illuminate\Validation\ValidationException;

class PracticeSnapshot
{
    /**
     * @param  array<string, mixed>  $data
     * @return array{title:string,mode:string,difficulty:string,question_count:int,questions:list<array<string,mixed>>}
     */
    public static function fromDraft(array $data): array
    {
        $draft = $data['draft'];
        $questions = [];
        foreach ($data['questions'] as $question) {
            $options = $data['options']->get($question->id, collect())->pluck('content', 'label');
            if ($options->keys()->all() !== ['A', 'B', 'C', 'D'] || $options->contains(fn (string $value): bool => blank($value))
                || ! $options->has($question->correct_option) || blank($question->prompt) || blank($question->reasoning)
                || $question->subject_id !== $draft->subject_id || ($draft->chapter_id && $question->chapter_id !== $draft->chapter_id)) {
                throw ValidationException::withMessages(['publish' => "Check the chapter, prompt, options and explanation for question {$question->position}."]);
            }
            $item = [
                'prompt' => $question->prompt, 'passage' => $question->passage,
                'options' => $options->values()->all(), 'answer' => strpos('ABCD', $question->correct_option),
                'solution' => $question->solution, 'explanation' => $question->reasoning,
            ];
            if (! $draft->chapter_id) {
                $item['chapter'] = ['slug' => 'chapter-'.$question->chapter_id, 'title' => $question->chapter];
            }
            $questions[] = $item;
        }

        return [
            'title' => $draft->title, 'mode' => $draft->chapter_id ? 'chapter' : 'full',
            'difficulty' => $draft->difficulty, 'question_count' => count($questions), 'questions' => $questions,
        ];
    }
}
