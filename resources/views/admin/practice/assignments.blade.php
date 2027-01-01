@extends('admin.practice.layout')

@section('title', 'Assignments')

@section('content')
    @vite('resources/js/assignment-form.js')
    @php
        $manual = old('source') === 'manual';
        $scope = old('scope') === 'full' ? 'full' : 'chapter';
        $field = 'w-full min-w-0 rounded-lg border border-slate-300 bg-white px-3 py-2.5 font-normal text-slate-900';
        $index = route('practice-admin.assignments.index', absolute: false);
    @endphp
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1>New assignment</h1>
        <div class="flex flex-wrap items-center gap-5">
            <a href="#published" class="text-sm font-semibold text-emerald-800 hover:underline">Published</a>
            <a href="#drafts" class="flex items-center gap-2 text-sm font-semibold text-violet-800 hover:underline">View drafts <x-icon name="arrow"/></a>
        </div>
    </div>
    <p class="mt-2 text-slate-600">Create a private draft for review. Students won’t see it.</p>

    @if($errors->any() && ! $errors->has('unpublish'))
        <div role="alert" class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-900">
            <p class="font-bold">Draft wasn’t saved. Fix the issues below and try again.</p>
            <ul class="mt-2 list-inside list-disc">@foreach($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul>
        </div>
    @endif

    <form id="assignment-form" action="{{ route('practice-admin.assignments.store', absolute: false) }}" method="POST"
          enctype="multipart/form-data" class="mt-7 grid gap-5 text-sm lg:grid-cols-[minmax(0,1.35fr)_minmax(0,1fr)]">
        @csrf
        <section class="min-w-0 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-7">
            <h2 class="flex items-center gap-3 text-xl!"><span class="grid size-8 place-items-center rounded-full bg-violet-100 text-sm text-violet-800">1</span>Assignment details</h2>
            <div class="mt-6 grid gap-5 font-semibold sm:grid-cols-2">
                <label class="grid min-w-0 gap-2">Class
                    <select name="class_id" class="{{ $field }}" required>
                        <option value="">Choose class</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" @selected(old('class_id', $defaultClass) == $class->id)>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="grid min-w-0 gap-2">Subject
                    <select name="subject_id" class="{{ $field }}" required>
                        <option value="">Choose subject</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" data-parent="{{ $subject->class_id }}" @selected(old('subject_id', $defaultSubject) == $subject->id)>{{ $subject->name }}</option>
                        @endforeach
                    </select>
                </label>
                <fieldset class="min-w-0">
                    <legend class="mb-2">Coverage</legend>
                    <div class="grid grid-cols-2 rounded-lg bg-slate-100 p-1">
                        @foreach(['chapter' => 'Chapter-wise', 'full' => 'Full syllabus'] as $value => $label)
                            <label class="cursor-pointer rounded-md px-1 py-2 text-center text-xs text-slate-600 has-checked:bg-white has-checked:text-violet-800 has-checked:shadow-sm has-focus-visible:ring-2 has-focus-visible:ring-violet-500">
                                <input class="sr-only" type="radio" name="scope" value="{{ $value }}" @checked($scope === $value)>{{ $label }}
                            </label>
                        @endforeach
                    </div>
                </fieldset>
                <label class="grid min-w-0 gap-2">Difficulty
                    <select name="difficulty" class="{{ $field }}" required>
                        @foreach($levels as $key => $level)
                            <option value="{{ $key }}" @selected(old('difficulty', 'easy') === $key)>{{ $level['label'] }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="grid min-w-0 gap-2 sm:col-span-2" @if($scope === 'full') hidden @endif>Chapter
                    <select name="chapter_id" class="{{ $field }}" required @disabled($scope === 'full')>
                        <option value="">Choose a chapter</option>
                        @foreach($chapters as $chapter)
                            <option value="{{ $chapter->id }}" data-parent="{{ $chapter->subject_id }}" @selected(old('chapter_id') == $chapter->id)>{{ $chapter->number }} · {{ $chapter->title }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="grid min-w-0 gap-2 sm:col-span-2">Assignment title
                    <input name="title" type="text" maxlength="180" value="{{ is_string(old('title')) ? old('title') : '' }}"
                           placeholder="e.g. Pollination and fertilisation" required class="{{ $field }}">
                </label>
            </div>
            <p class="mt-5 text-slate-600">Missing a class, subject or chapter? <a class="font-semibold text-violet-800 hover:underline" href="{{ route('practice-admin.catalog.classes', absolute: false) }}">Manage catalog</a></p>
        </section>

        <section class="flex min-w-0 flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-7">
            <h2 class="flex items-center gap-3 text-xl!"><span class="grid size-8 place-items-center rounded-full bg-violet-100 text-sm text-violet-800">2</span>Questions</h2>
            <fieldset class="mt-5 flex rounded-xl bg-slate-100 p-1">
                <legend class="sr-only">How to add questions</legend>
                @foreach(['csv' => 'Upload CSV', 'manual' => 'Write manually'] as $key => $label)
                    <label class="flex-1 cursor-pointer rounded-lg px-2 py-2.5 text-center font-semibold text-slate-600 has-checked:bg-white has-checked:text-violet-800 has-checked:shadow-sm has-focus-visible:ring-2 has-focus-visible:ring-violet-500">
                        <input class="sr-only" type="radio" name="source" value="{{ $key }}" @checked($manual === ($key === 'manual'))>{{ $label }}
                    </label>
                @endforeach
            </fieldset>
            <div data-source="manual" @if(! $manual) hidden @endif class="my-6 rounded-xl bg-violet-50 p-5">
                <h3 class="text-base text-violet-950">Start with a blank draft</h3>
                <p class="mt-2 leading-6 text-slate-700">Save the assignment details, then write your first question. Add four options, mark the correct answer and explain why it’s correct.</p>
            </div>
            <div data-source="csv" @if($manual) hidden @endif>
                @foreach(['chapter' => 'Chapter-wise', 'full' => 'Full syllabus'] as $key => $label)
                    <div data-template="{{ $key }}" @if($scope !== $key) hidden @endif class="mt-6 rounded-xl bg-violet-50 p-4">
                        <p class="font-semibold text-violet-950">{{ $label }} CSV</p>
                        <p class="mt-1 text-slate-700">{{ $key === 'full' ? 'Enter the chapter_number for each question in the first column.' : 'All questions will use the chapter you select.' }}</p>
                        <a class="mt-3 inline-flex items-center gap-2 font-bold text-violet-800 hover:underline" download
                           href="{{ route('practice-admin.assignments.template', $key, false) }}"><x-icon name="download"/>Download CSV template</a>
                    </div>
                @endforeach
                <p class="mt-4 leading-6 text-slate-600">Keep the header. Add one question per row with four options, the correct letter (A–D) and your reasoning. Solution, topic and passage are optional.</p>
                <label class="mt-5 grid gap-2 font-semibold">Upload questions
                    <input name="csv" type="file" accept=".csv,text/csv" required @disabled($manual) aria-describedby="file-hint"
                           class="w-full min-w-0 rounded-lg border border-dashed border-slate-300 p-2 font-normal text-slate-600 file:mr-3 file:cursor-pointer file:rounded-md file:bg-slate-100 file:px-3 file:py-2 file:font-semibold file:text-slate-800">
                </label>
                <p class="mt-2 mb-5 text-xs text-slate-500" id="file-hint">UTF-8 CSV · Up to {{ $maxRows }} questions · {{ $maxMb }} MB max</p>
            </div>
            <button type="submit" class="mt-auto flex items-center justify-center gap-2 rounded-lg bg-violet-700 px-4 py-3 font-bold text-white hover:bg-violet-800 disabled:opacity-60"><span data-button-label>{{ $manual ? 'Create draft and add question' : 'Save draft' }}</span> <x-icon name="arrow"/></button>
        </section>
    </form>

    <section id="published" class="mt-9 scroll-mt-6">
        <h2>Published assignments</h2>
        @if(session('publication_status'))
            <p role="status" class="mt-4 rounded-lg bg-emerald-50 p-4 text-sm text-emerald-900">{{ session('publication_status') }}</p>
        @endif
        @error('unpublish')<p role="alert" class="mt-4 rounded-lg bg-rose-50 p-4 text-sm text-rose-900">{{ $message }}</p>@enderror
        <div class="mt-4 divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-white text-sm shadow-xs">
            @forelse($published as $item)
                @php($link = rtrim(config('app.url'), '/').route('practice.assignments.show', $item->id, false))
                <article class="flex flex-wrap items-start justify-between gap-4 px-5 py-5">
                    <div class="min-w-0 grow basis-80 wrap-anywhere">
                        <h3 class="text-base">{{ $item->title }}</h3>
                        <p class="mt-1 text-slate-600">{{ $item->school_class }} · {{ $item->subject }} · {{ $item->chapter ? 'Ch. '.$item->number.' '.$item->chapter : 'Full syllabus' }}</p>
                        <p class="mt-1 text-slate-600">{{ ucfirst($item->difficulty) }} · {{ $item->question_count }} {{ Str::plural('question', (int) $item->question_count) }}</p>
                        <div class="mt-3 flex flex-wrap items-center gap-3">
                            <a class="font-semibold text-violet-800 hover:underline" href="{{ $link }}" target="_blank" rel="noopener noreferrer">Open student link ↗</a>
                            <button type="button" class="rounded-lg bg-violet-50 px-3 py-2 font-semibold text-violet-800 hover:bg-violet-100" data-copy-link="{{ $link }}" aria-live="polite">Copy link</button>
                        </div>
                        <p class="mt-2 text-xs text-slate-600 select-all">{{ $link }}</p>
                    </div>
                    <details class="max-w-64">
                        <summary class="cursor-pointer py-2 font-semibold text-rose-700 hover:underline">Unpublish</summary>
                        <form method="POST" action="{{ route('practice-admin.assignments.unpublish', $item->id, false) }}" class="rounded-xl bg-rose-50 p-3">
                            @csrf
                            <input type="hidden" name="version" value="{{ $item->version }}">
                            <p>Hide this test and pause its link? Students who already started can finish. Publishing again restores the same link.</p>
                            <button class="mt-3 rounded-lg bg-rose-700 px-3 py-2 font-semibold text-white hover:bg-rose-800">Confirm unpublish</button>
                        </form>
                    </details>
                </article>
            @empty
                <p class="p-5 text-slate-600">Open a saved draft to review and publish it here.</p>
            @endforelse
        </div>
        @if($published->hasPages())
            <nav class="mt-4 flex gap-5 text-sm font-semibold text-violet-800" aria-label="Published pages">
                @unless($published->onFirstPage())<a href="{{ $index }}?published={{ $published->currentPage() - 1 }}#published">Previous</a>@endunless
                @if($published->hasMorePages())<a href="{{ $index }}?published={{ $published->currentPage() + 1 }}#published">Next</a>@endif
            </nav>
        @endif
    </section>

    <section id="drafts" class="mt-9 scroll-mt-6">
        <h2>Saved drafts</h2>
        <div class="mt-4 divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-white shadow-xs">
            @forelse($drafts as $draft)
                <a href="{{ route('practice-admin.assignments.show', $draft->id, false) }}" class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 text-sm hover:text-violet-800">
                    <div>
                        <h3 class="text-base">{{ $draft->title }}</h3>
                        <p class="mt-1 text-slate-600">{{ $draft->school_class }} · {{ $draft->subject }} · {{ $draft->number ? 'Ch. '.$draft->number.' '.$draft->chapter : 'Full syllabus' }}</p>
                    </div>
                    <span class="flex items-center gap-3 font-medium">{{ ucfirst($draft->difficulty) }} · {{ $draft->question_count }} {{ Str::plural('question', $draft->question_count) }} <x-icon name="chevron"/></span>
                </a>
            @empty
                <p class="px-5 py-5 text-sm text-slate-600">No drafts here yet. Your assignments will appear here.</p>
            @endforelse
        </div>
        @if($drafts->hasPages())
            <nav class="mt-4 flex gap-5 text-sm font-semibold text-violet-800" aria-label="Draft pages">
                @unless($drafts->onFirstPage())<a href="{{ $index }}?page={{ $drafts->currentPage() - 1 }}#drafts">Previous</a>@endunless
                @if($drafts->hasMorePages())<a href="{{ $index }}?page={{ $drafts->currentPage() + 1 }}#drafts">Next</a>@endif
            </nav>
        @endif
    </section>
@endsection
