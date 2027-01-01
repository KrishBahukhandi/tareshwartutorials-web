<?php

use App\Http\Controllers\Admin\PracticeAssignmentController;
use App\Http\Controllers\Admin\PracticeCatalogController;
use App\Http\Controllers\Admin\PracticeDashboardController;
use App\Http\Controllers\Admin\PracticePreviewController;
use App\Http\Controllers\Admin\PracticeQuestionController;
use App\Http\Controllers\Admin\PracticeResultsController;
use App\Http\Controllers\Admin\ResourceController as AdminResourceController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordChangeController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Public\PracticeController;
use App\Http\Controllers\Public\PracticeStudentController;
use App\Http\Controllers\Public\ResourceController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\RequirePracticeAdmin;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

Route::domain(config('practice.admin_host'))->name('practice-admin.')
    ->middleware(['throttle:60,1', RequirePracticeAdmin::class])
    ->group(function () {
        Route::get('/', [PracticeCatalogController::class, 'index'])->defaults('catalogLevel', 'classes')->name('dashboard');
        Route::get('/results', [PracticeResultsController::class, 'index'])->name('results');
        Route::post('/sign-out', [PracticeDashboardController::class, 'logout'])->name('logout');

        Route::prefix('assignments')->name('assignments.')->controller(PracticeAssignmentController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/template/{scope}.csv', 'template')->whereIn('scope', ['chapter', 'full'])->name('template');
            Route::post('/', 'store')->name('store');
            Route::get('/{assignment}', 'show')->whereNumber('assignment')->name('show');
        });

        Route::prefix('assignments/{assignment}')->whereNumber(['assignment', 'question'])->name('assignments.')->group(function () {
            Route::post('/publish', [PracticeAssignmentController::class, 'publish'])->name('publish');
            Route::post('/unpublish', [PracticeAssignmentController::class, 'unpublish'])->name('unpublish');
            Route::get('/preview', [PracticePreviewController::class, 'show'])->name('preview');
            Route::post('/preview', [PracticePreviewController::class, 'grade'])->name('grade');

            Route::prefix('questions')->name('questions.')->controller(PracticeQuestionController::class)->group(function () {
                Route::get('/create', 'form')->name('create');
                Route::post('/', 'save')->name('store');
                Route::get('/{question}/edit', 'form')->name('edit');
                Route::patch('/{question}', 'save')->name('update');
                Route::delete('/{question}', 'destroy')->name('destroy');
            });
        });

        $catalogPaths = [
            'classes' => '/catalog',
            'subjects' => '/catalog/classes/{classId}/subjects',
            'chapters' => '/catalog/classes/{classId}/subjects/{subjectId}/chapters',
        ];
        foreach ($catalogPaths as $level => $path) {
            Route::whereNumber(['classId', 'subjectId', 'entry'])->controller(PracticeCatalogController::class)->group(function () use ($level, $path) {
                Route::get($path, 'index')->defaults('catalogLevel', $level)->name("catalog.{$level}");
                Route::post($path, 'save')->defaults('catalogLevel', $level)->name("catalog.{$level}.store");
                Route::patch($path.'/{entry}', 'save')->defaults('catalogLevel', $level)->name("catalog.{$level}.update");
                Route::delete($path.'/{entry}', 'destroy')->defaults('catalogLevel', $level)->name("catalog.{$level}.destroy");
            });
        }

        Route::any('/{path}', fn () => abort(404))->where('path', '.*');
    });

// Public reads need no session or cookies, even when the session store is remote.
Route::withoutMiddleware([StartSession::class, ShareErrorsFromSession::class, PreventRequestForgery::class])
    ->group(function () {
        Route::get('/', [ResourceController::class, 'home'])->name('home');
        Route::get('/notes', [ResourceController::class, 'index'])->name('notes.index');
        Route::get('/search', [SearchController::class, 'index'])->name('search');
        Route::get('/practice', [PracticeController::class, 'index'])->name('practice.index');
        Route::get('/notes/{freeResource}', [ResourceController::class, 'show'])->whereNumber('freeResource')->name('notes.show');
        Route::get('/notes/{freeResource}/download', [ResourceController::class, 'download'])->whereNumber('freeResource')->name('notes.download');
        Route::view('/practice/class-12-history-sample', 'public.practice.history-sample')->name('practice.history.sample');
        Route::get('/practice/class-12-history-sample/download', fn (): BinaryFileResponse => response()->download(
            resource_path('revision/class-12-history-practice-sample.pdf'),
            'class-12-history-practice-sample.pdf',
            ['Content-Type' => 'application/pdf', 'X-Robots-Tag' => 'noindex'],
        ))->name('practice.history.sample.download');
        Route::view('/practice/class-12-history', 'public.practice.history-part-3')->name('practice.history.part-three');
        Route::get('/practice/class-12-history/download', fn (): BinaryFileResponse => response()->download(
            resource_path('revision/class-12-history-part-3-practice.pdf'),
            'class-12-history-part-3-practice.pdf',
            ['Content-Type' => 'application/pdf', 'X-Robots-Tag' => 'noindex'],
        ))->name('practice.history.part-three.download');
        Route::view('/projects/class-10-consumer-rights', 'public.practice.consumer-rights-worksheet')->name('projects.consumer-rights');
        Route::get('/projects/class-10-consumer-rights/download', fn (): BinaryFileResponse => response()->download(
            resource_path('revision/class-10-consumer-rights-worksheet.pdf'),
            'class-10-consumer-rights-worksheet.pdf',
            ['Content-Type' => 'application/pdf', 'X-Robots-Tag' => 'noindex'],
        ))->name('projects.consumer-rights.download');
        Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
        Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
        Route::view('/terms', 'public.terms')->name('terms');
        Route::view('/privacy', 'public.privacy')->name('privacy');
    });

Route::prefix('practice')->name('practice.')->middleware('throttle:60,1,practice-student-account')
    ->controller(PracticeStudentController::class)->group(function () {
        Route::post('google/sign-in', 'signIn')->name('google.sign-in')->block();
        Route::get('google/callback', 'callback')->name('google.callback')->block(30, 10);
        Route::post('progress/import', 'import')->name('progress.import')->block();
        Route::post('progress/sign-out', 'signOut')->name('progress.sign-out')->block();
    });

Route::prefix('practice')->name('practice.')->controller(PracticeController::class)->group(function () {
    Route::get('progress', 'progress')->name('progress')->middleware('throttle:60,1');
    Route::get('assignments/{assignment}', 'published')->whereNumber('assignment')->name('assignments.show')->block();
    Route::post('assignments/{assignment}', 'startPublished')->whereNumber('assignment')->name('assignments.start')->middleware('throttle:15,1')->block();
    Route::get('tests/{subject}/{assignment}', 'retiredTest')->name('tests.retired');
    Route::get('attempts/{attempt}', 'show')->whereUuid('attempt')->name('attempt.show')->block();
    Route::post('attempts/{attempt}', 'submit')->whereUuid('attempt')->name('attempt.submit')->middleware('throttle:15,1')->block(120, 10);
});

if (config('app.bundled_notes_only')) {
    return;
}

Route::get('/login', [LoginController::class, 'showForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:6,1')->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/forgot-password', [ForgotPasswordController::class, 'show'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'send'])->middleware('throttle:5,1')->name('password.email');
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'show'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->middleware('throttle:5,1')->name('password.update');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/change-password', [PasswordChangeController::class, 'show'])->name('password.change');
    Route::put('/change-password', [PasswordChangeController::class, 'update'])->name('password.change.update');

    Route::prefix('admin')->name('admin.')->controller(AdminResourceController::class)->group(function () {
        Route::get('/', 'index')->name('dashboard');
        Route::get('resources', 'index')->name('resources.index');
        Route::get('resources/create', 'create')->name('resources.create');
        Route::post('resources', 'store')->name('resources.store');
        Route::get('resources/{resource}/preview', 'preview')->name('resources.preview');
        Route::post('resources/{resource}/restore', 'restore')->name('resources.restore');
        Route::delete('resources/{resource}', 'destroy')->name('resources.destroy');
        Route::patch('resources/{resource}/toggle', 'toggle')->name('resources.toggle');
    });
});
