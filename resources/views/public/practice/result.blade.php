@extends(isset($preview) ? 'admin.practice.layout' : 'layouts.public')

@section('title', isset($preview) ? 'Preview result' : 'Your '.($attempt['className'] ?? 'Class 12').' practice result')
@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    @php
        $language = $attempt['subject'] === 'hindi' ? 'hi' : 'en';
    @endphp
    <div class="page-heading max-w-[900px]" data-practice-completed="{{ $attempt['id'] }}">
        <p class="metadata">{{ $attempt['className'] ?? 'Class 12' }} {{ $attempt['subjectName'] }} · <span lang="{{ $attempt['test']['mode'] === 'chapter' ? $language : 'en' }}">{{ $attempt['test']['title'] }}</span>@if(isset($attempt['test']['difficulty'])) · {{ ucfirst($attempt['test']['difficulty']) }}@endif</p>
        <h1>Your practice result</h1>
    </div>
    <section aria-label="Score summary" class="mb-10 max-w-[900px] rounded-3xl bg-(--hero) p-5 sm:p-7">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <p><strong class="block text-4xl font-bold leading-tight">{{ $attempt['score'] }} of {{ $attempt['total'] }}</strong> correct</p>
            <p class="font-semibold">{{ round($attempt['score'] * 100 / $attempt['total']) }}%</p>
        </div>
        <progress class="practice-progress mt-4 block h-2 w-full" aria-label="Marks earned" value="{{ $attempt['score'] }}" max="{{ $attempt['total'] }}"></progress>
        @if($attempt['progressSaved'] ?? false)
            <a href="{{ route('practice.progress') }}" class="text-link mt-4">View my saved progress <x-icon name="arrow"/></a>
        @elseif(array_key_exists('progressSaved', $attempt))
            <p class="mt-4" role="status">Your score is available here. Saving to your history is temporarily unavailable.</p>
        @endif
        @if($attempt['emailStatus'] === 'sent')
            <p class="mt-4" role="status">We sent a copy to the email address you entered.</p>
        @elseif(in_array($attempt['emailStatus'], ['unconfirmed', 'limited'], true))
            <p class="mt-4" role="status">Email delivery wasn’t confirmed. Your score and answer review are available here.</p>
        @endif
        <div class="mt-5 flex flex-wrap gap-3">
            @if(isset($preview))
                <a class="button" href="{{ route('practice-admin.assignments.preview', $preview->id, false) }}">Try again</a>
                <a class="button secondary" href="{{ route('practice-admin.assignments.show', $preview->id, false) }}">Return to draft</a>
            @elseif(isset($attempt['publication']))
                <a class="button" href="{{ route('practice.assignments.show', $attempt['publication']) }}">Try this test again</a>
                <a class="button secondary" href="{{ route('practice.index', ['class' => $attempt['classLevel'], 'subject' => $attempt['subject'], 'mode' => $attempt['test']['mode']]) }}">Choose another test <x-icon name="arrow"/></a>
            @else
                @if(isset($attempt['test']['next_assignment']))
                    <a class="button" href="{{ route('practice.tests.show', [$attempt['subject'], $attempt['test']['next_assignment']]) }}">Try {{ ucfirst(\App\Support\PracticeCatalog::DIFFICULTIES[$attempt['test']['difficulty']]['next']) }} next <x-icon name="arrow"/></a>
                @endif
                @isset($attempt['assignment'])
                    <a class="button @if(isset($attempt['test']['next_assignment'])) secondary @endif" href="{{ route('practice.tests.show', [$attempt['subject'], $attempt['assignment']]) }}">Try this test again</a>
                @endisset
                <a class="button secondary" href="{{ route('practice.index', ['subject' => $attempt['subject'], 'mode' => isset($attempt['test']['chapter_count']) ? 'full' : null]).(isset($attempt['test']['chapter_slug']) ? '#'.$attempt['test']['chapter_slug'] : '') }}">Choose another test <x-icon name="arrow"/></a>
            @endif
        </div>
        @if(isset($attempt['test']['difficulty'], $attempt['test']['note_id']))
            <a class="text-link mt-4" href="{{ route('notes.show', $attempt['test']['note_id']) }}">Review the study notes <x-icon name="arrow"/></a>
        @endif
    </section>

    @if(isset($attempt['chapterScores']))
        <details class="mb-8 max-w-[900px] rounded-2xl border border-(--line) bg-(--surface) p-4 sm:p-5">
            <summary class="cursor-pointer font-semibold">Score by chapter</summary>
            <ul class="mt-3 divide-y divide-(--line)">
                @foreach($attempt['chapterScores'] as $slug => $chapterScore)
                    <li class="grid grid-cols-[minmax(0,1fr)_auto] items-baseline gap-3 py-2">
                        @if(isset($preview) || isset($attempt['publication']))
                            <span class="text-sm">{{ $chapterScore['title'] }}</span>
                        @else
                            <a class="text-link min-w-0 text-sm" href="{{ route('practice.tests.show', [$attempt['subject'], $slug.'-'.$attempt['test']['difficulty']]) }}">
                                <span class="sr-only">Practise </span>{{ $chapterScore['title'] }}
                            </a>
                        @endif
                        <span class="font-semibold">{{ $chapterScore['score'] }} of {{ $chapterScore['total'] }}</span>
                    </li>
                @endforeach
            </ul>
        </details>
    @endif

    <section class="mb-14 max-w-[900px]" aria-labelledby="answer-review" data-practice-result>
        <h2 class="mb-4" id="answer-review">Answer review</h2>
        @if($attempt['score'] > 0 && $attempt['score'] < $attempt['total'])
            <div data-practice-filters hidden class="mb-4 flex flex-wrap gap-2" role="group" aria-label="Filter reviewed answers">
                <button type="button" class="practice-question-link px-3" data-practice-filter="all" aria-pressed="true">All answers</button>
                <button type="button" class="practice-question-link px-3" data-practice-filter="missed" aria-pressed="false">Missed ({{ $attempt['total'] - $attempt['score'] }})</button>
            </div>
        @endif
        <ol class="grid gap-4">
            @foreach($attempt['test']['questions'] as $index => $question)
                @php
                    $selected = $attempt['answers'][$index];
                    $correct = $selected === $question['answer'];
                @endphp
                <li data-practice-correct="{{ $correct ? 'true' : 'false' }}" class="rounded-2xl border border-(--line) bg-(--surface) p-4 sm:px-6">
                    <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
                        <p class="muted text-sm font-semibold">Question {{ $index + 1 }}</p>
                        <p class="practice-answer-state" data-correct="{{ $correct ? 'true' : 'false' }}">{{ $correct ? 'Correct' : 'Incorrect' }}</p>
                    </div>
                    <h3 class="font-semibold" lang="{{ $language }}">{{ $question['prompt'] }}</h3>
                    <x-practice-passage :passage="$question['passage'] ?? null" :language="$language" class="mt-2"/>
                    <p class="mt-2"><strong>Your answer.</strong> <span lang="{{ $language }}">{{ $question['options'][$selected] }}</span></p>
                    @unless($correct)
                        <p class="mt-1"><strong>Correct answer.</strong> <span lang="{{ $language }}">{{ $question['options'][$question['answer']] }}</span></p>
                    @endunless
                    @isset($question['solution'])
                        <p class="mt-2 whitespace-pre-line" lang="{{ $language }}"><strong>Solution.</strong> {{ $question['solution'] }}</p>
                    @endisset
                    <p class="muted mt-2 whitespace-pre-line" lang="{{ $language }}">{{ $question['explanation'] }}</p>
                </li>
            @endforeach
        </ol>
    </section>
@endsection
