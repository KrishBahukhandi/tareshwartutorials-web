<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GradePracticePreviewRequest;
use App\Support\PracticeAssignmentAdmin;
use App\Support\PracticeScore;
use App\Support\PracticeSnapshot;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        $attempt = [
            'id' => $data['revision'], 'emailStatus' => 'off',
            'subject' => $draft->subject_slug, 'subjectName' => $draft->subject, 'className' => $draft->school_class,
            'test' => PracticeSnapshot::fromDraft($data),
        ];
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

        return view($submission ? 'public.practice.result' : 'public.practice.quiz', [
            'attempt' => $attempt, 'preview' => $draft, 'email' => $request->attributes->get('practice_admin')->email,
        ]);
    }
}
