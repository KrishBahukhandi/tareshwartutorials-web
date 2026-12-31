<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GradePracticePreviewRequest;
use App\Support\PracticeAssignmentAdmin;
use App\Support\PracticeScore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class PracticePreviewController extends Controller
{
    public function show(Request $request, PracticeAssignmentAdmin $assignments, int $assignment): View|RedirectResponse
    {
        return $this->render($request, $assignments, $assignment);
    }

    public function grade(GradePracticePreviewRequest $request, PracticeAssignmentAdmin $assignments, int $assignment): View|RedirectResponse
    {
        return $this->render($request, $assignments, $assignment, $request->validated());
    }

    /** @param array{preview_id:string,answers:list<int|string>}|null $submission */
    private function render(Request $request, PracticeAssignmentAdmin $assignments, int $assignment, ?array $submission = null): View|RedirectResponse
    {
        $data = $assignments->detail($assignment);
        $draft = $data['draft'];
        if ($data['questions']->isEmpty()) {
            return redirect()->away(route('practice-admin.assignments.show', $assignment))
                ->withErrors(['preview' => 'Add a question before previewing this draft.']);
        }

        $attempt = $this->attempt($data);
        if ($submission !== null) {
            if ($submission['preview_id'] !== $attempt['id']) {
                return redirect()->away(route('practice-admin.assignments.preview', $assignment))
                    ->withErrors(['preview' => 'This draft changed. Try the updated preview from the beginning.']);
            }
            $questions = $attempt['test']['questions'];
            if (count($submission['answers']) !== count($questions)) {
                return redirect()->away(route('practice-admin.assignments.preview', $assignment))->withErrors(['answers' => 'Answer every question.']);
            }
            $attempt += PracticeScore::grade($questions, $submission['answers']);
        }

        URL::useAssetOrigin('https://'.config('practice.admin_host'));

        return view($submission ? 'public.practice.result' : 'public.practice.quiz', [
            'attempt' => $attempt, 'preview' => $draft, 'email' => $request->attributes->get('practice_admin')->email,
        ]);
    }

    /** @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function attempt(array $data): array
    {
        $draft = $data['draft'];
        $questions = [];
        foreach ($data['questions'] as $question) {
            $item = [
                'prompt' => $question->prompt, 'passage' => $question->passage,
                'options' => $data['options'][$question->id]->pluck('content')->all(),
                'answer' => strpos('ABCD', $question->correct_option),
                'solution' => $question->solution, 'explanation' => $question->reasoning,
            ];
            if (! $draft->chapter_id) {
                $item['chapter'] = ['slug' => 'chapter-'.$question->chapter_id, 'title' => $question->chapter];
            }
            $questions[] = $item;
        }

        return [
            'id' => hash('sha256', serialize([$draft->id, $data['questions']->pluck('revision')->all()])),
            'subject' => $draft->subject_slug, 'subjectName' => $draft->subject, 'className' => $draft->school_class,
            'emailStatus' => 'off',
            'test' => ['title' => $draft->title, 'mode' => $draft->chapter_id ? 'chapter' : 'full',
                'difficulty' => $draft->difficulty, 'questions' => $questions],
        ];
    }
}
