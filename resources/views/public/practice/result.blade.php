@extends('layouts.public')

@section('title', 'Your Class 12 practice result')
@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <div class="page-heading max-w-[820px]">
        <p class="metadata">Class 12 {{ $attempt['subjectName'] }} · {{ $attempt['test']['title'] }}</p>
        <h1>Your practice result</h1>
        <p class="summary"><strong>{{ $attempt['score'] }} of {{ $attempt['total'] }}</strong> correct · {{ round($attempt['score'] * 100 / $attempt['total']) }}%</p>
        @if($attempt['emailStatus'] === 'sent')
            <p role="status">We sent a copy to the email address you entered.</p>
        @elseif(in_array($attempt['emailStatus'], ['unconfirmed', 'limited'], true))
            <p role="status">Email delivery wasn’t confirmed. Your score and answer review are available here.</p>
        @endif
        <a class="button mt-5" href="{{ route('practice.index', ['subject' => $attempt['subject']]) }}">Choose another test <x-icon name="arrow"/></a>
    </div>

    <section class="mb-14 max-w-[820px]" aria-labelledby="answer-review">
        <h2 class="mb-4" id="answer-review">Answer review</h2>
        <ol class="grid gap-4">
            @foreach($attempt['test']['questions'] as $index => $question)
                @php($selected = $attempt['answers'][$index])
                <li class="rounded-2xl border border-(--line) bg-(--surface) p-4 sm:px-6">
                    <h3 class="font-semibold">{{ $index + 1 }}. {{ $question['prompt'] }}</h3>
                    <p class="mt-2"><strong>{{ $selected === $question['answer'] ? 'Correct' : 'Incorrect' }}.</strong> Your answer was {{ $question['options'][$selected] }}.</p>
                    @if($selected !== $question['answer'])
                        <p class="mt-1"><strong>Correct answer.</strong> {{ $question['options'][$question['answer']] }}</p>
                    @endif
                    <p class="muted mt-2">{{ $question['explanation'] }}</p>
                </li>
            @endforeach
        </ol>
    </section>
@endsection
