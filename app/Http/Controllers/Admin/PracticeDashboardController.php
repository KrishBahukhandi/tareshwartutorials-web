<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\PracticeCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;

class PracticeDashboardController extends Controller
{
    public function index(Request $request): View
    {
        URL::useAssetOrigin('https://'.config('practice.admin_host'));
        $chapters = DB::connection('supabase_progress')->table('chapters')
            ->join('subjects', 'subjects.id', '=', 'chapters.subject_id')
            ->join('classes', 'classes.id', '=', 'subjects.class_id')
            ->where('classes.slug', 'class-12')->where('subjects.slug', 'biology')
            ->whereIn('chapters.slug', PracticeCatalog::biologyChapterSlugs())
            ->orderBy('chapters.number')->get(['chapters.number', 'chapters.slug', 'chapters.title']);
        $assignments = collect(PracticeCatalog::assignments('biology'))->whereNotNull('difficulty');
        $sets = $assignments->where('mode', 'chapter');
        $full = $assignments->where('mode', 'full');

        return view('admin.practice.dashboard', [
            'email' => $request->attributes->get('practice_admin')->email,
            'chapters' => $chapters,
            'levels' => PracticeCatalog::DIFFICULTIES,
            'counts' => $assignments->map(fn (array $set): int => count($set['questions'])),
            'totalQuestions' => $sets->sum(fn (array $set): int => count($set['questions'])),
            'chapterTests' => $sets->count(),
            'fullTests' => $full->count(),
            'showFull' => $request->query('mode') === 'full',
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        DB::connection('supabase_progress')->table('activity_logs')->insert([
            'admin_id' => $request->attributes->get('practice_admin')->id,
            'action' => 'sign_out',
        ]);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->away('https://'.config('practice.admin_host').'/cdn-cgi/access/logout');
    }
}
