@extends('layouts.admin')
@section('title', 'Manage notes')
@section('content')
    <div class="section-heading flex-wrap mt-12 mb-6">
        <h1>Manage notes</h1>
        <a class="button" href="{{ route('admin.resources.create') }}">Upload note</a>
    </div>
    <x-admin-alerts/>
    <ul class="divide-y divide-gray-200 mb-8">
        @forelse($resources as $resource)
            <li class="flex flex-wrap gap-x-8 gap-y-3 items-center py-5">
                <div class="grow">
                    <strong>{{ $resource->title }}</strong>
                    <span class="metadata">
                        <span>{{ $resource->classLabel() }}</span><span>{{ $resource->subject }}</span>
                        <span>{{ $resource->is_published ? 'Published' : 'Hidden' }}</span>
                    </span>
                </div>
                <div class="flex items-center flex-wrap gap-5">
                    <a class="text-link" href="{{ route('admin.resources.preview', $resource) }}" target="_blank" rel="noopener">Preview</a>
                    <form method="POST" action="{{ route('admin.resources.toggle', $resource) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="is_published" value="{{ (int) !$resource->is_published }}">
                        <button class="text-link">{{ $resource->is_published ? 'Hide' : 'Publish' }}</button>
                    </form>
                    <form method="POST" action="{{ route('admin.resources.destroy', $resource) }}" data-delete-note>
                        @csrf
                        @method('DELETE')
                        <button class="text-red-800 font-semibold text-sm">Delete</button>
                    </form>
                </div>
                @unless($resource->chapterSlug())
                    <details class="w-full text-sm">
                        <summary class="cursor-pointer muted w-fit">Restore missing PDF</summary>
                        <form method="POST" action="{{ route('admin.resources.restore', $resource) }}" enctype="multipart/form-data"
                            class="flex flex-wrap items-center gap-3 mt-4">
                            @csrf
                            <label>Original PDF <input type="file" class="max-w-full file:underline" name="file" accept="application/pdf" required></label>
                            <button class="text-link">Restore at original link</button>
                        </form>
                    </details>
                @endunless
            </li>
        @empty
            <li>Upload the first PDF to start the library.</li>
        @endforelse
    </ul>
    {{ $resources->links() }}
@endsection
