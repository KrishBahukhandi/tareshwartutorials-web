<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePracticeAssignmentRequest;
use App\Support\PracticeAssignmentAdmin;
use App\Support\PracticeAssignmentCsv;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PracticeAssignmentController extends Controller
{
    public function index(Request $request, PracticeAssignmentAdmin $assignments): View
    {
        return view('admin.practice.assignments', $assignments->page() + ['email' => $request->attributes->get('practice_admin')->email]);
    }

    public function template(string $scope, PracticeAssignmentCsv $csv): Response
    {
        return response(implode(',', $csv->columns($scope))."\r\n", 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="questions-'.$scope.'.csv"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function store(StorePracticeAssignmentRequest $request, PracticeAssignmentAdmin $assignments): RedirectResponse
    {
        try {
            $id = $assignments->create($request->validated(), $request->attributes->get('practice_admin')->id);
        } catch (ValidationException $error) {
            throw $error->redirectTo(route('practice-admin.assignments.index'));
        }

        if ($request->validated('source') === 'manual') {
            return redirect()->away(route('practice-admin.assignments.questions.create', $id))->with('draft_created', true);
        }

        return redirect()->away(route('practice-admin.assignments.show', $id))->with('draft_created', true);
    }

    public function show(Request $request, PracticeAssignmentAdmin $assignments, int $assignment): View
    {
        return view('admin.practice.draft', $assignments->detail($assignment) + ['email' => $request->attributes->get('practice_admin')->email]);
    }

    public function publish(Request $request, PracticeAssignmentAdmin $assignments, int $assignment): RedirectResponse
    {
        try {
            $revision = $request->input('revision');
            $assignments->publish($assignment, is_string($revision) ? $revision : '', $request->attributes->get('practice_admin')->id);
        } catch (ValidationException $error) {
            throw $error->redirectTo(route('practice-admin.assignments.show', $assignment));
        }

        return redirect()->away(route('practice-admin.assignments.index').'#published')
            ->with('publication_status', 'Published in student practice. You can now share the student link.');
    }

    public function unpublish(Request $request, PracticeAssignmentAdmin $assignments, int $assignment): RedirectResponse
    {
        try {
            $assignments->unpublish($assignment, $request->integer('version'), $request->attributes->get('practice_admin')->id);
        } catch (ValidationException $error) {
            throw $error->redirectTo(route('practice-admin.assignments.index').'#published');
        }

        return redirect()->away(route('practice-admin.assignments.show', $assignment))
            ->with('question_status', 'Unpublished. New attempts are blocked. Publish again to reactivate the same student link.');
    }
}
