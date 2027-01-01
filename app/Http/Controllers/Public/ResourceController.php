<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\FreeResource;
use App\Support\BundledChapters;
use App\Support\NoteCatalog;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use League\Flysystem\FilesystemException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResourceController extends Controller
{
    public function home(): View
    {
        $notes = NoteCatalog::all();
        $classes = $notes->groupBy('class_level');
        $featured = $notes->sortByDesc(fn (FreeResource $note): int => $note->view_count + $note->download_count)
            ->unique('subject')->take(6);

        return view('public.home', compact('classes', 'featured'));
    }

    public function index(Request $request): View
    {
        $classLevel = $request->query('class', '10');
        $subject = $request->query('subject');
        abort_unless(is_string($classLevel) && in_array($classLevel, ['10', '11', '12'], true), 404);
        abort_if($subject !== null && ! is_string($subject), 404);

        $subjects = NoteCatalog::all()->where('class_level', $classLevel)->groupBy('subject');
        if ($subject) {
            abort_unless($subjects->has($subject) || in_array($subject, FreeResource::subjectsForClass($classLevel), true), 404);
        }

        $syllabus = BundledChapters::syllabus($classLevel);
        $catalog = BundledChapters::catalog();
        [$prescribed, $supplementary] = $subjects->get($subject, collect())->partition(
            fn (FreeResource $note): bool => ($catalog[$note->getKey()]['curriculum_label'] ?? null) === 'CBSE chapter',
        );
        $practiceSubject = $subject ? (Str::slug($subject) ?: 'name-'.substr(hash('sha256', Str::lower($subject)), 0, 24)) : false;

        return view('public.resources.index', compact('subjects', 'classLevel', 'subject', 'syllabus', 'prescribed', 'supplementary', 'practiceSubject'));
    }

    public function show(FreeResource $freeResource): View
    {
        abort_unless($freeResource->isPublishedNote(), 404);
        $related = NoteCatalog::all()
            ->where('class_level', $freeResource->class_level)
            ->where('subject', $freeResource->subject)
            ->where('id', '!=', $freeResource->id);

        if (! config('app.bundled_notes_only')) {
            defer(fn () => FreeResource::whereKey($freeResource)->toBase()->increment('view_count'));
        }

        return view('public.resources.show', compact('freeResource', 'related'));
    }

    public function download(Request $request, FreeResource $freeResource): StreamedResponse|BinaryFileResponse|Response
    {
        abort_unless($freeResource->isPublishedNote(), 404);

        $disposition = $request->boolean('preview') ? 'inline' : 'attachment';
        $chapter = $freeResource->chapterSlug();
        if ($chapter) {
            $response = response()->download(resource_path("revision/{$chapter}.pdf"), "{$chapter}.pdf", [], $disposition);
        } else {
            $response = $this->storedPdf($freeResource, $disposition);
        }

        if (! config('app.bundled_notes_only') && $disposition === 'attachment' && $response->isSuccessful() && ! $request->isMethod('HEAD')) {
            defer(fn () => FreeResource::whereKey($freeResource)->toBase()->increment('download_count'));
        }

        return $response;
    }

    private function storedPdf(FreeResource $freeResource, string $disposition): StreamedResponse|Response
    {
        try {
            $stream = Storage::disk(config('filesystems.public_files'))->readStream($freeResource->file_path);
        } catch (FilesystemException $exception) {
            report($exception);
            $stream = null;
        }

        if (! is_resource($stream)) {
            return response()->view('errors.404', ['note' => $freeResource], 404);
        }

        return response()->streamDownload(function () use ($stream): void {
            try {
                fpassthru($stream);
            } finally {
                fclose($stream);
            }
        }, basename($freeResource->file_path), ['Content-Type' => 'application/pdf'], $disposition);
    }
}
