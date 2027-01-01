@extends('admin.practice.layout')

@section('title', 'Assignment draft')

@section('content')
    <a class="text-sm font-semibold text-violet-800 hover:underline" href="{{ route('practice-admin.assignments.index', absolute: false) }}#drafts">← Back to assignments</a>
    @if(session('draft_created'))
        <p role="status" class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">Draft saved. Only the admin can see these questions.</p>
    @endif
    @if($errors->any())
        <p role="alert" class="mt-4 rounded-lg bg-rose-50 p-4 text-sm text-rose-900">{{ $errors->first() }}</p>
    @endif
    @if(session('question_status'))
        <p role="status" class="mt-4 rounded-lg bg-emerald-50 p-4 text-sm text-emerald-900">{{ session('question_status') }}</p>
    @endif
    <div class="mt-6 flex flex-wrap items-center gap-3 text-sm font-semibold">
        <span class="rounded-full bg-violet-100 px-3 py-1 text-violet-900">Private draft</span>
        {{ $draft->school_class }} · {{ $draft->subject }} · {{ $draft->number ? 'Ch. '.$draft->number.' '.$draft->chapter : 'Full syllabus' }}
    </div>
    <h1 class="mt-3">{{ $draft->title }}</h1>
    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
        <p class="text-slate-600">{{ ucfirst($draft->difficulty) }} · {{ $questions->count() }} {{ Str::plural('question', $questions->count()) }}</p>
        <div class="flex flex-wrap gap-3 text-sm font-semibold">
            @if($questions->isNotEmpty())
                <a class="rounded-lg border border-violet-200 bg-white px-4 py-2.5 text-violet-800 hover:bg-violet-50" href="{{ route('practice-admin.assignments.preview', $draft->id, false) }}">Student preview</a>
            @endif
            <a href="{{ route('practice-admin.assignments.questions.create', $draft->id, false) }}" class="rounded-lg bg-violet-700 px-4 py-2.5 text-white hover:bg-violet-800">+ Add question</a>
        </div>
    </div>
    @if($questions->isNotEmpty())
        <details class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-950">
            <summary class="cursor-pointer font-bold">Publish assignment</summary>
            <p class="mt-3 leading-6">Anyone can find this test in student practice or open the student link. Unpublish it before editing questions.</p>
            <form method="POST" action="{{ route('practice-admin.assignments.publish', $draft->id, false) }}">
                @csrf
                <input type="hidden" name="revision" value="{{ $revision }}">
                <button class="mt-4 rounded-lg bg-emerald-800 px-4 py-2.5 font-bold text-white hover:bg-emerald-900">Confirm publish</button>
            </form>
        </details>
    @else
        <p class="mt-6 rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-600">Add your first question to enable the student preview and publishing.</p>
    @endif
    <ol class="mt-6 grid gap-4">
        @foreach($questions as $question)
            <li id="question-{{ $question->id }}" class="scroll-mt-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-xs target:border-violet-400 sm:p-7">
                <div class="flex flex-wrap items-center justify-between gap-3 text-sm font-semibold">
                    <p class="text-violet-800">Question {{ $question->position }} @unless($draft->number) · Ch. {{ $question->number }} {{ $question->chapter }} @endunless @if($question->topic !== null) · {{ $question->topic }} @endif</p>
                    <div class="flex min-w-0 flex-wrap items-start gap-4">
                        <a class="rounded-lg bg-slate-100 px-3 py-2 hover:bg-violet-100" href="{{ route('practice-admin.assignments.questions.edit', [$draft->id, $question->id], false) }}">Edit<span class="sr-only"> question {{ $question->position }}</span></a>
                        <details class="max-w-64">
                            <summary class="cursor-pointer py-2 text-rose-700 hover:underline">Remove<span class="sr-only"> question {{ $question->position }}</span></summary>
                            <form class="rounded-xl bg-rose-50 p-3" method="POST" action="{{ route('practice-admin.assignments.questions.destroy', [$draft->id, $question->id], false) }}">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="revision" value="{{ $question->revision }}">
                                <p class="font-normal">Remove question {{ $question->position }} from this draft? This cannot be undone.</p>
                                <button class="mt-3 rounded-lg bg-rose-700 px-3 py-2 text-white hover:bg-rose-800">Confirm removal</button>
                            </form>
                        </details>
                    </div>
                </div>
                @if($question->passage !== null)<p class="mt-3 rounded-lg bg-slate-50 p-4 whitespace-pre-wrap text-slate-700">{{ $question->passage }}</p>@endif
                <h2 class="mt-3 text-lg! leading-relaxed! whitespace-pre-wrap">{{ $question->prompt }}</h2>
                <ul class="mt-4 grid gap-2 text-sm md:grid-cols-2">
                    @foreach($options->get($question->id, []) as $option)
                        @php($correct = $option->label === $question->correct_option)
                        <li @class(['flex items-start gap-2 rounded-lg border px-3 py-2.5', 'border-emerald-200 bg-emerald-50 text-emerald-900' => $correct, 'border-slate-200' => ! $correct])>
                            <strong>{{ $option->label }}.</strong><span class="whitespace-pre-wrap">{{ $option->content }}</span>
                            @if($correct)<span class="ml-auto text-xs font-bold">Correct</span>@endif
                        </li>
                    @endforeach
                </ul>
                @foreach(['solution' => 'Solution', 'reasoning' => 'Reasoning'] as $field => $label)
                    @if($question->{$field} !== null)
                        <p class="mt-4 text-sm leading-relaxed whitespace-pre-wrap text-slate-700"><strong>{{ $label }}</strong> · {{ $question->{$field} }}</p>
                    @endif
                @endforeach
            </li>
        @endforeach
    </ol>
@endsection
