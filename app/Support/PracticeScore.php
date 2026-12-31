<?php

namespace App\Support;

class PracticeScore
{
    /**
     * @param  list<array{answer:int, chapter?:array{slug:string, title:string}}>  $questions
     * @param  list<int|string>  $answers
     * @return array{answers:list<int>, score:int, total:int, chapterScores?:array<string, array{title:string, score:int, total:int}>}
     */
    public static function grade(array $questions, array $answers): array
    {
        $answers = array_map('intval', $answers);
        $score = 0;
        $chapterScores = [];
        foreach ($questions as $index => $question) {
            $mark = (int) ($question['answer'] === $answers[$index]);
            $score += $mark;
            if (isset($question['chapter'])) {
                $chapter = $question['chapter'];
                $slug = $chapter['slug'];
                $chapterScores[$slug] ??= ['title' => $chapter['title'], 'score' => 0, 'total' => 0];
                $chapterScores[$slug]['score'] += $mark;
                $chapterScores[$slug]['total']++;
            }
        }

        $result = ['answers' => $answers, 'score' => $score, 'total' => count($questions)];
        if ($chapterScores !== []) {
            $result['chapterScores'] = $chapterScores;
        }

        return $result;
    }
}
