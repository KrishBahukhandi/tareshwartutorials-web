<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePracticeAssignmentRequest;
use App\Support\PracticeAssignmentAdmin;
use App\Support\PracticeAssignmentCsv;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PracticeAssignmentController extends Controller
{
    public function index(Request $request, PracticeAssignmentAdmin $assignments): View
    {
        URL::useAssetOrigin('https://'.config('practice.admin_host'));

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
        URL::useAssetOrigin('https://'.config('practice.admin_host'));

        return view('admin.practice.draft', $assignments->detail($assignment) + ['email' => $request->attributes->get('practice_admin')->email]);
    }
}
