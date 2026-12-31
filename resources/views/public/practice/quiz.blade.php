@extends(isset($preview) ? 'admin.practice.layout' : 'layouts.public')

@section('title', $attempt['test']['title'].' | Practice test')
@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    @php
        $language = $attempt['subject'] === 'hindi' ? 'hi' : 'en';
    @endphp
    <div class="page-heading max-w-[900px]">
        <p class="metadata">
            {{ $attempt['className'] ?? 'Class 12' }} {{ $attempt['subjectName'] }} ·
            @if(isset($attempt['test']['difficulty'])){{ ucfirst($attempt['test']['difficulty']) }} · @endif
            {{ count($attempt['test']['questions']) }} {{ count($attempt['test']['questions']) === 1 ? 'question' : 'questions' }}
        </p>
        <h1 lang="{{ $attempt['test']['mode'] === 'chapter' ? $language : 'en' }}">{{ $attempt['test']['title'] }}</h1>
    </div>
    <form method="post" action="{{ isset($preview) ? route('practice-admin.assignments.grade', $preview->id, false) : route('practice.attempt.submit', $attempt['id']) }}" data-practice-attempt="{{ $attempt['id'] }}" class="mb-14 grid max-w-[1040px] gap-5 lg:grid-cols-[minmax(0,1fr)_260px]">
        @csrf
        @isset($preview)
            <input type="hidden" name="preview_id" value="{{ $attempt['id'] }}">
        @endisset
        <div class="min-w-0">
            @if($errors->any())
                <p role="alert" class="mb-4 rounded-lg border border-(--ring) bg-(--surface) p-4 font-semibold">{{ $errors->first('preview') ?: 'Check that you’ve selected one answer for every question.' }}</p>
            @endif
            <div data-practice-progress hidden class="mb-5 rounded-2xl border border-(--line) bg-(--surface) px-4 py-3 sm:px-5">
                <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-1">
                    <p class="font-semibold" data-practice-step></p>
                    <p class="muted text-sm" data-practice-count aria-live="polite"></p>
                </div>
                <progress class="practice-progress mt-2 block h-1.5 w-full" value="0" max="{{ count($attempt['test']['questions']) }}" aria-label="Questions answered"></progress>
            </div>
            <p data-practice-notice role="alert" class="mb-4 rounded-lg border border-(--ring) bg-(--surface) p-4" hidden></p>

            <div class="grid gap-5">
                @foreach($attempt['test']['questions'] as $index => $question)
                    <fieldset data-practice-question class="min-w-0 rounded-2xl border border-(--line) bg-(--surface) p-4 sm:p-6" id="question-{{ $index + 1 }}" aria-labelledby="question-heading-{{ $index + 1 }}">
                        <h2 data-practice-heading id="question-heading-{{ $index + 1 }}" tabindex="-1" class="mb-4 text-lg font-semibold leading-snug whitespace-pre-line" lang="{{ $language }}">{{ $index + 1 }}. {{ $question['prompt'] }}</h2>
                        <x-practice-passage :passage="$question['passage'] ?? null" :language="$language" :expanded="true"/>
                        <div class="grid gap-2">
                            @foreach($question['options'] as $optionIndex => $option)
                                <label class="flex min-h-11 cursor-pointer items-center gap-3 rounded-lg border border-(--line) bg-(--bg) px-3 py-2 has-checked:border-(--ring) has-checked:bg-(--hero)">
                                    <input type="radio" name="answers[{{ $index }}]" value="{{ $optionIndex }}" required @checked((string) old('answers.'.$index, '') === (string) $optionIndex) class="size-4 shrink-0 accent-(--accent)">
                                    <span data-practice-option class="min-w-0 whitespace-pre-line" lang="{{ $language }}">{{ $option }}</span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endforeach
            </div>

            <section data-practice-review hidden aria-labelledby="practice-review-heading" class="rounded-2xl border border-(--line) bg-(--surface) p-4 sm:p-6">
                <h2 id="practice-review-heading" tabindex="-1">Review your choices</h2>
                <p class="muted mt-2">You can change a choice before you submit the test.</p>
                <ol class="mt-5 divide-y divide-(--line)">
                    @foreach($attempt['test']['questions'] as $index => $question)
                        <li class="flex flex-wrap items-start justify-between gap-x-4 gap-y-1 py-3">
                            <div class="min-w-0 grow">
                                <p class="font-semibold" lang="{{ $language }}">{{ $index + 1 }}. {{ $question['prompt'] }}</p>
                                <p class="muted mt-1" data-practice-choice>Unanswered</p>
                                <x-practice-passage :passage="$question['passage'] ?? null" :language="$language" class="mt-2"/>
                            </div>
                            <button type="button" class="text-link py-1" data-practice-jump="{{ $index }}" aria-label="Edit question {{ $index + 1 }}">Edit</button>
                        </li>
                    @endforeach
                </ol>
            </section>

            <div data-practice-navigation hidden class="mt-5 flex flex-wrap items-center justify-between gap-3">
                <button type="button" class="button secondary" data-practice-previous>Previous</button>
                <button type="button" class="button" data-practice-next><span>Next question</span> <x-icon name="arrow"/></button>
            </div>
            <div data-practice-submit class="mt-5 flex flex-wrap items-center justify-between gap-3">
                <button type="button" class="button secondary" data-practice-return hidden>Back to questions</button>
                <button type="submit" class="button">Submit test <x-icon name="arrow"/></button>
            </div>
        </div>

        <aside data-practice-map hidden class="order-first lg:order-last">
            <details class="rounded-2xl border border-(--line) bg-(--surface) p-4">
                <summary class="cursor-pointer font-semibold">Question navigator</summary>
                <nav aria-label="Jump to a question" class="mt-3 grid grid-cols-[repeat(auto-fill,minmax(38px,1fr))] gap-2">
                    @foreach($attempt['test']['questions'] as $index => $question)
                        <button type="button" class="practice-question-link" data-practice-jump="{{ $index }}" aria-label="Question {{ $index + 1 }}">{{ $index + 1 }}</button>
                    @endforeach
                </nav>
                <button type="button" class="text-link mt-4" data-practice-open-review>Review answers <x-icon name="arrow"/></button>
            </details>
        </aside>
    </form>
@endsection
