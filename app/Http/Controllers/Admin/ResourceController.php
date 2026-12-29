<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreNoteRequest;
use App\Models\FreeResource;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class ResourceController extends Controller
{
    public function index(): View
    {
        $resources = FreeResource::notes()->latest('id')->paginate(20);

        return view('admin.resources.index', compact('resources'));
    }

    public function create(): View
    {
        $taxonomy = FreeResource::ncertSubjectsByClass();

        return view('admin.resources.create', compact('taxonomy'));
    }

    public function store(StoreNoteRequest $request): RedirectResponse
    {
        $disk = config('filesystems.public_files');
        $path = $request->file('file')->store('free-resources', $disk);
        if (! $path) {
            return back()->withInput()->withErrors(['file' => 'The PDF could not be saved. Please try again.']);
        }

        try {
            FreeResource::create([
                ...$request->safe()->except('file'),
                'type' => 'note',
                'file_path' => $path,
                'is_published' => $request->boolean('is_published', true),
            ]);
        } catch (Throwable $error) {
            Storage::disk($disk)->delete($path);

            throw $error;
        }

        return redirect()->route('admin.resources.index')->with('success', 'Note uploaded.');
    }

    public function preview(Request $request, FreeResource $resource): Response|BinaryFileResponse
    {
        abort_unless($resource->type === 'note', 404);

        if ($request->boolean('pdf')) {
            $chapter = $resource->chapterSlug();
            abort_unless($chapter, 404);

            return response()->file(resource_path("revision/{$chapter}.pdf"), [
                'Cache-Control' => 'private, no-store',
                'X-Robots-Tag' => 'noindex',
            ]);
        }

        return response()->view('public.resources.show', [
            'freeResource' => $resource,
            'related' => collect(),
            'preview' => true,
        ])->header('Cache-Control', 'private, no-store')->header('X-Robots-Tag', 'noindex');
    }

    public function restore(Request $request, FreeResource $resource): RedirectResponse
    {
        abort_unless($resource->type === 'note', 404);
        abort_if($resource->chapterSlug(), 409);
        $request->validate(['file' => StoreNoteRequest::PDF_RULES]);

        return Cache::lock('note-file:'.$resource->id, 60)->block(5, function () use ($resource, $request): RedirectResponse {
            $resource->refresh();
            $disk = Storage::disk(config('filesystems.public_files'));
            if ($disk->exists($resource->file_path)) {
                return back()->withErrors(['file' => 'This PDF already exists.']);
            }

            $path = $disk->putFileAs(dirname($resource->file_path), $request->file('file'), basename($resource->file_path));
            if (! $path) {
                return back()->withErrors(['file' => 'The file could not be restored.']);
            }

            $resource->touch();

            return back()->with('success', 'PDF restored at its original link.');
        });
    }

    public function destroy(FreeResource $resource): RedirectResponse
    {
        abort_unless($resource->type === 'note', 404);

        return Cache::lock('note-file:'.$resource->id, 60)->block(5, function () use ($resource): RedirectResponse {
            $resource->delete();
            if (! $resource->chapterSlug() && ! FreeResource::where('file_path', $resource->file_path)->exists()) {
                Storage::disk(config('filesystems.public_files'))->delete($resource->file_path);
            }

            return back()->with('success', 'Note deleted.');
        });
    }

    public function toggle(Request $request, FreeResource $resource): RedirectResponse
    {
        abort_unless($resource->type === 'note', 404);
        $request->validate(['is_published' => ['sometimes', 'boolean']]);
        $resource->update(['is_published' => $request->boolean('is_published', ! $resource->is_published)]);

        return back()->with('success', $resource->is_published ? 'Note published.' : 'Note hidden.');
    }
}
