@extends('admin.practice.layout')

@php
    $heading = ucfirst($level);
    $singular = ['classes' => 'class', 'subjects' => 'subject', 'chapters' => 'chapter'][$level];
    $routeName = "practice-admin.catalog.{$level}";
    $index = route($routeName, $parameters, false);
    $field = $level === 'chapters' ? 'title' : 'name';
@endphp

@section('title', $heading)

@section('content')
    @if($schoolClass)
        <nav aria-label="Catalog breadcrumb" class="mb-4 flex flex-wrap items-center gap-2 text-sm text-slate-600">
            <a class="font-semibold text-violet-800 hover:underline" href="{{ route('practice-admin.catalog.classes', absolute: false) }}">Classes</a>
            <span aria-hidden="true">/</span>
            @if($subject)
                <a class="font-semibold text-violet-800 hover:underline" href="{{ route('practice-admin.catalog.subjects', ['classId' => $schoolClass->id], false) }}">{{ $schoolClass->name }}</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ $subject->name }}</span>
            @else
                <span aria-current="page">{{ $schoolClass->name }}</span>
            @endif
        </nav>
    @endif

    <h1>{{ $heading }}</h1>
    @if($subject || $schoolClass)
        <p class="mt-2 text-slate-600">{{ $subject ? $schoolClass->name.' · '.$subject->name : $schoolClass->name }}</p>
    @endif
    @if(session('catalog_status'))
        <p role="status" class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">{{ session('catalog_status') }}</p>
    @endif
    @if($errors->any())
        <div role="alert" class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-900">
            <ul class="list-inside list-disc">@foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul>
        </div>
    @endif

    @if($remove)
        <section aria-labelledby="remove-title" class="mt-6 rounded-2xl border border-rose-200 bg-white p-5">
            <h2 id="remove-title" class="text-lg!">{{ $removeBlocked ? 'Cannot remove '.$singular : 'Remove '.$remove->{$field}.'?' }}</h2>
            @if($removeBlocked)
                <p class="mt-2 text-sm text-slate-600">{{ $removeBlocked }}</p>
                <a href="{{ $index }}" class="mt-4 inline-block font-semibold text-violet-800 hover:underline">Back to {{ strtolower($heading) }}</a>
            @else
                <p class="mt-2 text-sm text-slate-600">This permanently removes the catalog entry.</p>
                <form method="POST" action="{{ route($routeName.'.destroy', [...$parameters, 'entry' => $remove->id], false) }}" class="mt-4 flex flex-wrap items-center gap-4">
                    @csrf
                    @method('DELETE')
                    <button class="rounded-lg bg-rose-700 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-800">Remove {{ $singular }}</button>
                    <a href="{{ $index }}" class="text-sm font-semibold text-violet-800 hover:underline">Cancel</a>
                </form>
            @endif
        </section>
    @endif

    <div class="mt-7 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_21rem]">
        <section aria-label="{{ $heading }} list" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
            @forelse($rows as $row)
                <article class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 last:border-b-0">
                    <div class="flex min-w-0 flex-wrap items-center gap-x-3 gap-y-1">
                        @if($level === 'chapters')
                            <span class="shrink-0 text-sm tabular-nums text-slate-500">{{ sprintf('%02d', $row->number) }}</span>
                        @endif
                        <h2 class="text-base! font-semibold">{{ $row->{$field} }}</h2>
                        @if($row->bundled)
                            <span class="rounded-full bg-violet-50 px-2 py-1 text-xs font-medium text-violet-800">Bundled</span>
                        @endif
                    </div>
                    <div class="flex flex-wrap items-center gap-4 text-sm font-semibold">
                        @if($level === 'classes')
                            <a class="text-violet-800 hover:underline" href="{{ route('practice-admin.catalog.subjects', ['classId' => $row->id], false) }}">Subjects <span aria-hidden="true">→</span></a>
                        @elseif($level === 'subjects')
                            <a class="text-violet-800 hover:underline" href="{{ route('practice-admin.catalog.chapters', [...$parameters, 'subjectId' => $row->id], false) }}">Chapters <span aria-hidden="true">→</span></a>
                        @endif
                        <a class="text-slate-700 hover:underline" aria-label="Edit {{ $row->{$field} }}" href="{{ route($routeName, [...$parameters, 'edit' => $row->id], false) }}#entry-form">Edit</a>
                        @unless($row->bundled)
                            <a class="text-rose-800 hover:underline" aria-label="Remove {{ $row->{$field} }}" href="{{ route($routeName, [...$parameters, 'remove' => $row->id], false) }}#remove-title">Remove</a>
                        @endunless
                    </div>
                </article>
            @empty
                <p class="px-5 py-8 text-sm text-slate-600">No {{ strtolower($heading) }} yet. Add a {{ $singular }} to get started.</p>
            @endforelse
            @if($rows->hasPages())
                <nav aria-label="{{ $heading }} pages" class="flex items-center justify-between gap-4 border-t border-slate-200 px-5 py-3 text-sm font-semibold">
                    @if($rows->previousPageUrl())
                        <a class="text-violet-800 hover:underline" href="{{ $index }}?page={{ $rows->currentPage() - 1 }}">Previous</a>
                    @else
                        <span></span>
                    @endif
                    <span class="text-slate-600">Page {{ $rows->currentPage() }}</span>
                    @if($rows->hasMorePages())
                        <a class="text-violet-800 hover:underline" href="{{ $index }}?page={{ $rows->currentPage() + 1 }}">Next</a>
                    @else
                        <span></span>
                    @endif
                </nav>
            @endif
        </section>

        <section id="entry-form" aria-labelledby="entry-title" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
            <h2 id="entry-title" class="text-xl!">{{ $edit ? 'Edit '.$singular : 'Add a '.$singular }}</h2>
            <form method="POST" action="{{ $edit ? route($routeName.'.update', [...$parameters, 'entry' => $edit->id], false) : $index }}" class="mt-5 grid gap-4">
                @csrf
                @if($edit) @method('PATCH') @endif
                @if($level === 'chapters')
                    <label class="grid gap-1.5 text-sm font-semibold" for="number">
                        Chapter number
                        <input id="number" type="number" name="number" required min="1" max="999" @readonly($fixedNumber)
                               value="{{ $fixedNumber ? $edit->number : old('number', $edit?->number) }}"
                               class="rounded-lg border border-slate-300 px-3 py-2.5 read-only:bg-slate-100">
                    </label>
                @endif
                <label class="grid gap-1.5 text-sm font-semibold" for="label">
                    {{ $level === 'chapters' ? 'Chapter title' : ucfirst($singular).' name' }}
                    <input id="label" name="label" type="text" value="{{ old('label', $edit?->{$field}) }}" required maxlength="180"
                           class="rounded-lg border border-slate-300 px-3 py-2.5">
                </label>
                <div class="flex flex-wrap items-center gap-4">
                    <button class="rounded-lg bg-violet-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-violet-800">{{ $edit ? 'Save changes' : 'Add '.$singular }}</button>
                    @if($edit)
                        <a class="text-sm font-semibold text-violet-800 hover:underline" href="{{ $index }}">Cancel</a>
                    @endif
                </div>
            </form>
        </section>
    </div>
@endsection
