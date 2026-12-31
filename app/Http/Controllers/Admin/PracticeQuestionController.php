<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SavePracticeQuestionRequest;
use App\Support\PracticeQuestionAdmin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PracticeQuestionController extends Controller
{
    public function form(Request $request, PracticeQuestionAdmin $questions, int $assignment, ?int $question = null): View
    {
        URL::useAssetOrigin('https://'.config('practice.admin_host'));

        return view('admin.practice.question', $questions->form($assignment, $question) + [
            'email' => $request->attributes->get('practice_admin')->email,
        ]);
    }

    public function save(SavePracticeQuestionRequest $request, PracticeQuestionAdmin $questions, int $assignment, ?int $question = null): RedirectResponse
    {
        try {
            $id = $questions->save($assignment, $question, $request->validated(), $request->attributes->get('practice_admin')->id);
        } catch (ValidationException $error) {
            throw $error->redirectTo($error->redirectTo ?? $request->formUrl());
        }

        $next = $request->validated('after') === 'another'
            ? route('practice-admin.assignments.questions.create', $assignment)
            : route('practice-admin.assignments.show', $assignment).'#question-'.$id;

        return redirect()->away($next)->with('question_status', $question ? 'Changes saved.' : 'Question added.');
    }

    public function destroy(Request $request, PracticeQuestionAdmin $questions, int $assignment, int $question): RedirectResponse
    {
        $questions->remove($assignment, $question, is_string($request->input('revision')) ? $request->input('revision') : '', $request->attributes->get('practice_admin')->id);

        return redirect()->away(route('practice-admin.assignments.show', $assignment))->with('question_status', 'Question removed.');
    }
}
