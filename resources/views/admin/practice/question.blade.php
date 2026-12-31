@extends('admin.practice.layout')

@section('title', $question ? 'Edit question' : 'Add question')

@section('content')
    @php
        $back = route('practice-admin.assignments.show', $draft->id, false).($question ? '#question-'.$question->id : '');
        $action = $question ? route('practice-admin.assignments.questions.update', [$draft->id, $question->id], false) : route('practice-admin.assignments.questions.store', $draft->id, false);
        $field = 'mt-2 block w-full min-w-0 rounded-lg border border-slate-300 bg-white px-3 py-2.5 font-normal text-slate-900';
        $value = fn ($key, $default = '') => is_string(old($key, $default)) ? old($key, $default) : '';
    @endphp
    <a class="text-sm font-semibold text-violet-800 hover:underline" href="{{ $back }}">← Back to draft</a>
    <h1 class="mt-4">{{ $question ? 'Edit question '.$question->position : 'Add question' }}</h1>
    <p class="mt-2 text-slate-600">{{ $draft->school_class }} · {{ $draft->subject }} · {{ $draft->title }}</p>
    @if(session('draft_created') || session('question_status'))
        <p role="status" class="mt-4 rounded-lg bg-emerald-50 p-4 text-sm text-emerald-900">{{ session('question_status', 'Draft created. Add your first question below.') }}</p>
    @endif
    @if($errors->any())
        <ul role="alert" class="mt-4 list-inside list-disc rounded-lg bg-rose-50 p-4 text-sm text-rose-900">
            @foreach(array_unique($errors->all()) as $message)<li>{{ $message }}</li>@endforeach
        </ul>
    @endif
    <form method="POST" action="{{ $action }}" class="mt-6 grid items-start gap-5 text-sm font-semibold lg:grid-cols-[minmax(0,1.35fr)_minmax(0,1fr)]">
        @csrf
        @if($question)
            @method('PATCH')
            <input type="hidden" name="revision" value="{{ $value('revision', $question->revision) }}">
        @endif
        <section class="grid min-w-0 gap-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-7">
            <h2 class="text-xl!">Question and options</h2>
            @if($draft->chapter_id)
                <p class="rounded-lg bg-violet-50 p-3 text-violet-900">Ch. {{ $draft->number }} · {{ $draft->chapter }}</p>
            @else
                <label class="min-w-0">Chapter
                    <select name="chapter_id" class="{{ $field }}" required>
                        <option value="">Choose a chapter</option>
                        @foreach($chapters as $chapter)
                            <option value="{{ $chapter->id }}" @selected(old('chapter_id', $question?->chapter_id) == $chapter->id)>{{ $chapter->number }} · {{ $chapter->title }}</option>
                        @endforeach
                    </select>
                </label>
            @endif
            <label>Question
                <textarea name="prompt" rows="3" required class="{{ $field }}">{{ $value('prompt', $question?->prompt) }}</textarea>
            </label>
            <fieldset class="grid min-w-0 gap-3">
                <legend>Answer options</legend>
                <p class="mt-1 font-normal text-slate-600">Select the circle beside the correct option.</p>
                @foreach(['A', 'B', 'C', 'D'] as $letter)
                    <div class="flex min-w-0 items-center gap-3 rounded-xl border border-slate-200 p-3 has-checked:border-emerald-500 has-checked:bg-emerald-50">
                        <label class="flex cursor-pointer items-center gap-2 py-2">
                            <input type="radio" name="correct_option" value="{{ $letter }}" required class="size-4 accent-emerald-700" @checked(old('correct_option', $question?->correct_option) === $letter)>
                            <span class="sr-only">Correct option </span>{{ $letter }}
                        </label>
                        <textarea rows="2" class="min-w-0 flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 font-normal" required name="options[{{ $letter }}]" aria-label="Option {{ $letter }}" placeholder="Option {{ $letter }}">{{ $value('options.'.$letter, $choices[$letter] ?? '') }}</textarea>
                    </div>
                @endforeach
            </fieldset>
        </section>
        <section class="grid min-w-0 gap-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-7">
            <h2 class="text-xl!">Answer review</h2>
            <label>Reasoning
                <textarea name="reasoning" class="{{ $field }}" rows="4" placeholder="Explain why the answer is correct" required>{{ $value('reasoning', $question?->reasoning) }}</textarea>
            </label>
            <label>Solution <span class="font-normal text-slate-500">(optional)</span>
                <textarea name="solution" class="{{ $field }}" rows="3" placeholder="Show the steps" >{{ $value('solution', $question?->solution) }}</textarea>
            </label>
            <label>Topic <span class="font-normal text-slate-500">(optional)</span>
                <input name="topic" class="{{ $field }}" maxlength="255" value="{{ $value('topic', $question?->topic) }}">
            </label>
            <label>Reading passage <span class="font-normal text-slate-500">(optional)</span>
                <textarea name="passage" class="{{ $field }}" rows="3">{{ $value('passage', $question?->passage) }}</textarea>
            </label>
            <div class="flex flex-wrap items-center gap-3 border-t border-slate-100 pt-5">
                <button class="rounded-lg bg-violet-700 px-4 py-2.5 text-white hover:bg-violet-800">{{ $question ? 'Save changes' : 'Save question' }}</button>
                @unless($question)
                    <button name="after" value="another" class="rounded-lg border border-violet-200 px-4 py-2.5 text-violet-800 hover:bg-violet-50">Save and add another</button>
                @endunless
                <a class="p-2 text-slate-600 hover:underline" href="{{ $back }}">Cancel</a>
            </div>
        </section>
    </form>
@endsection
