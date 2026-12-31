@extends('admin.practice.layout')

@section('title', 'Assignment draft')

@section('content')
    <a class="text-sm font-semibold text-violet-800 hover:underline" href="{{ route('practice-admin.assignments.index', absolute: false) }}#drafts">← Back to assignments</a>
    @if(session('draft_created'))
        <p role="status" class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">Draft saved. Only the admin can see these questions.</p>
    @endif
    <div class="mt-6 flex flex-wrap items-center gap-3 text-sm font-semibold">
        <span class="rounded-full bg-violet-100 px-3 py-1 text-violet-900">Private draft</span>
        {{ $draft->school_class }} · {{ $draft->subject }} · {{ $draft->number ? 'Ch. '.$draft->number.' '.$draft->chapter : 'Full syllabus' }}
    </div>
    <h1 class="mt-3">{{ $draft->title }}</h1>
    <p class="mt-2 text-slate-600">{{ ucfirst($draft->difficulty) }} · {{ $questions->count() }} {{ Str::plural('question', $questions->count()) }}</p>
    <ol class="mt-6 grid gap-4">
        @foreach($questions as $question)
            <li class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs sm:p-7">
                <p class="text-sm font-semibold text-violet-800">Question {{ $question->position }} @unless($draft->number) · Ch. {{ $question->number }} {{ $question->chapter }} @endunless @if($question->topic !== null) · {{ $question->topic }} @endif</p>
                @if($question->passage !== null)<p class="mt-3 rounded-lg bg-slate-50 p-4 whitespace-pre-wrap text-slate-700">{{ $question->passage }}</p>@endif
                <h2 class="mt-3 text-lg! leading-relaxed! whitespace-pre-wrap">{{ $question->prompt }}</h2>
                <ul class="mt-4 grid gap-2 text-sm md:grid-cols-2">
                    @foreach($options[$question->id] as $option)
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
