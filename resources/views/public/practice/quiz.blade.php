@extends('layouts.public')

@section('title', $attempt['test']['title'].' | Practice test')
@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <div class="page-heading max-w-[820px]">
        <h1>{{ $attempt['test']['title'] }}</h1>
        <div class="metadata"><span>Class 12 {{ $attempt['subjectName'] }}</span><span>{{ count($attempt['test']['questions']) }} questions</span></div>
        <p class="summary">Choose one answer per question, then submit to check your score.</p>
    </div>
    <form method="post" action="{{ route('practice.attempt.submit', $attempt['id']) }}" class="mb-14 grid max-w-[820px] gap-5">
        @csrf
        @if($errors->any())
            <p role="alert" class="rounded-lg border border-(--ring) bg-(--surface) p-4 font-semibold">Check that you’ve selected one answer for every question.</p>
        @endif
        @foreach($attempt['test']['questions'] as $index => $question)
            <fieldset class="min-w-0 rounded-2xl border border-(--line) bg-(--surface) p-4 sm:px-6" id="question-{{ $index + 1 }}">
                <legend class="max-w-full px-2 font-semibold">{{ $index + 1 }}. {{ $question['prompt'] }}</legend>
                <div class="grid gap-2">
                    @foreach($question['options'] as $optionIndex => $option)
                        <label class="flex min-h-11 cursor-pointer items-center gap-3 rounded-lg border border-(--line) px-3 py-2 has-checked:border-(--ring) has-checked:bg-(--bg)">
                            <input type="radio" name="answers[{{ $index }}]" value="{{ $optionIndex }}" required @checked((string) old('answers.'.$index, '') === (string) $optionIndex) class="size-4 shrink-0 accent-(--accent)">
                            <span>{{ $option }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>
        @endforeach
        <div>
            <button type="submit" class="button">Submit test <x-icon name="arrow"/></button>
        </div>
    </form>
@endsection
