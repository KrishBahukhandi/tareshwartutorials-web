<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\PracticeProgress;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Throwable;

class PracticeResultsController extends Controller
{
    public function index(Request $request, PracticeProgress $progress): Response
    {
        $classLevel = $request->query('class', '12');
        $subject = $request->query('subject', 'biology');
        abort_unless(is_string($classLevel) && preg_match('/\A[a-z0-9-]{1,255}\z/', $classLevel)
            && is_string($subject) && preg_match('/\A[a-z0-9-]{1,255}\z/', $subject), 404);

        try {
            $report = $progress->report($classLevel, $subject);
        } catch (Throwable $exception) {
            Log::warning('Practice results unavailable.', ['type' => $exception::class]);

            return response()->view('admin.practice.results', [
                'email' => $request->attributes->get('practice_admin')->email,
                'unavailable' => true,
            ], 503);
        }

        return response()->view('admin.practice.results', $report + [
            'classLevel' => $classLevel,
            'subject' => $subject,
            'email' => $request->attributes->get('practice_admin')->email,
        ]);
    }
}
