@extends('layouts.public')

@section('title', 'Free Class 12 Practice Tests | Chapter and Full Syllabus')
@section('description', 'Free Class 12 chapter quizzes and full-syllabus tests in '.implode(', ', $subjects).'. Get instant scores and explanations.')
@section('canonical', route('practice.index'))

@section('content')
    @php
        $isBiology = $subject === 'biology';
        $isBiologyChapters = $isBiology && $mode === 'chapter';
    @endphp
    <div class="mt-8 max-w-[1040px] rounded-3xl bg-(--hero) px-5 py-8 sm:px-9 sm:py-10">
        @if($isBiologyChapters)
            <h1>Class 12 Biology practice</h1>
            <p class="mt-3 max-w-[590px]">Choose a chapter and difficulty. Get an instant score and an explanation for every answer.</p>
        @elseif($isBiology)
            <h1>Class 12 Biology full-syllabus tests</h1>
            <p class="mt-3 max-w-[590px]">Choose a free test at your level. After you submit, see your score for each chapter and where to practise next.</p>
        @else
            <h1>Class 12 practice tests</h1>
            <p class="mt-3 max-w-[590px]">Choose a chapter or practise the full syllabus. Check your score and review the explanations after each test.</p>
        @endif
    </div>

    @if($isBiology)
        <details class="mt-4 max-w-[1040px]">
            <summary class="cursor-pointer rounded-lg border border-(--line) bg-(--surface) px-4 py-3 font-semibold">{{ $isBiologyChapters ? 'Other subjects and full-syllabus tests' : 'Change subject or test type' }}</summary>
    @endif
    <form action="{{ route('practice.index') }}" method="get" class="mt-5 grid max-w-[1040px] items-end gap-4 rounded-2xl border border-(--line) bg-(--surface) p-4 sm:grid-cols-2 sm:p-6 lg:grid-cols-[minmax(95px,0.7fr)_minmax(130px,1fr)_minmax(256px,1.6fr)_auto]" aria-label="Filter practice tests">
        <label for="practice-class" class="grid gap-2 font-semibold">
            Class
            <select id="practice-class" name="class" class="min-h-11 w-full rounded-lg border border-(--line) bg-(--bg) px-3 font-normal">
                <option value="12">Class 12</option>
            </select>
        </label>
        <label for="practice-subject" class="grid gap-2 font-semibold">
            Subject
            <select id="practice-subject" name="subject" class="min-h-11 w-full rounded-lg border border-(--line) bg-(--bg) px-3 font-normal">
                @foreach($subjects as $key => $label)
                    <option value="{{ $key }}" @selected($subject === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <fieldset class="min-w-0">
            <legend class="mb-2 font-semibold">Test type</legend>
            <div class="grid grid-cols-2 gap-1 rounded-lg border border-(--line) bg-(--bg) p-1">
                @foreach(['chapter' => 'Chapter-wise', 'full' => 'Full syllabus'] as $value => $label)
                    <label class="cursor-pointer rounded-md focus-within:outline-2 focus-within:outline-(--ring) has-checked:bg-(--hero) has-checked:text-(--accent)">
                        <input class="sr-only" type="radio" name="mode" value="{{ $value }}" @checked($mode === $value)>
                        <span class="flex min-h-9 items-center justify-center px-2 text-center text-sm font-semibold">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>
        <button class="button justify-center" type="submit">Show tests <x-icon name="arrow"/></button>
    </form>
    @if($isBiology)
        </details>
    @endif

    @if($isBiologyChapters)
        <x-biology-assignments :chapters="$assignments"/>
    @else
        <section class="home-section" aria-labelledby="practice-assignments">
            @if($isBiology)
                <div class="flex max-w-[1040px] flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                    <h2 id="practice-assignments">Choose your difficulty</h2>
                    <a class="text-link text-sm" href="{{ route('practice.index', ['class' => 12, 'subject' => 'biology']) }}">Chapter-wise assignments <x-icon name="arrow"/></a>
                </div>
            @else
                <h2 id="practice-assignments">{{ $subjects[$subject] }} {{ $mode === 'full' ? Str::plural('full-syllabus test', count($assignments)) : 'chapter tests' }}</h2>
            @endif
            @if($subject === 'accountancy')
                <p class="muted mt-2">Part A is common. Choose the Part B option you study at school.</p>
            @endif
            <div @class(['mt-5 grid max-w-[1040px] gap-3', 'md:grid-cols-3' => $isBiology, 'sm:grid-cols-2' => ! $isBiology])>
                @foreach($assignments as $assignment => $test)
                    <a href="{{ route('practice.tests.show', [$subject, $assignment]) }}" class="subject-card">
                        <x-note-icon :subject="$subjects[$subject]"/>
                        <span class="grow">
                            <strong lang="{{ $subject === 'hindi' && $mode === 'chapter' ? 'hi' : 'en' }}">{{ isset($test['difficulty']) ? ucfirst($test['difficulty']) : $test['title'] }}</strong>
                            @if(isset($test['difficulty']))
                                <span class="muted mt-1 block text-sm">{{ \App\Support\PracticeCatalog::DIFFICULTIES[$test['difficulty']]['description'] }}</span>
                            @endif
                            <span class="metadata">
                                @if($test['section'])<span lang="{{ $subject === 'hindi' ? 'hi' : 'en' }}">{{ $test['section'] }}</span>@endif
                                <span>{{ count($test['questions']) }} questions</span>
                                @if(isset($test['chapter_count']))<span>· {{ $test['chapter_count'] }} chapters</span>@endif
                            </span>
                        </span>
                        <x-icon name="arrow"/>
                    </a>
                @endforeach
            </div>
            @if($subject === 'history')
                <a class="text-link mt-6" href="{{ route('practice.history.part-three') }}">Download the free History Part III written practice pack <x-icon name="arrow"/></a>
            @endif
        </section>
    @endif
@endsection
