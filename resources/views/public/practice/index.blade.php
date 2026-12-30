@extends('layouts.public')

@section('title', 'Free Class 12 Practice Tests | Chapter and Full Syllabus')
@section('description', 'Take a free Class 12 History, Physics or Chemistry quiz. Choose a chapter or the full syllabus, then check your score and answer explanations.')
@section('canonical', route('practice.index'))

@section('content')
    <div class="page-heading max-w-[820px]">
        <h1>Class 12 practice tests</h1>
        <p class="summary">Choose a chapter or practise the full syllabus. Every test is free and includes a score and answer explanations.</p>
    </div>

    <form action="{{ route('practice.index') }}" method="get" class="max-w-[980px] rounded-2xl border border-(--line) bg-(--surface) p-4 sm:p-6" aria-label="Filter practice tests">
        <div class="grid items-end gap-4 sm:grid-cols-2 lg:grid-cols-4">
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
            <label for="practice-type" class="grid gap-2 font-semibold">
                Test type
                <select id="practice-type" name="mode" class="min-h-11 w-full rounded-lg border border-(--line) bg-(--bg) px-3 font-normal">
                    <option value="chapter" @selected($mode === 'chapter')>Chapter-wise</option>
                    <option value="full" @selected($mode === 'full')>Full syllabus</option>
                </select>
            </label>
            <button class="button justify-center" type="submit">Show tests <x-icon name="arrow"/></button>
        </div>
    </form>

    <section class="home-section" aria-labelledby="practice-assignments">
        <h2 id="practice-assignments">{{ $subjects[$subject] }} {{ $mode === 'full' ? 'full-syllabus test' : 'chapter tests' }}</h2>
        <div class="mt-5 grid max-w-[980px] gap-3 sm:grid-cols-2">
            @foreach($assignments as $assignment => $test)
                <a href="{{ route('practice.tests.show', [$subject, $assignment]) }}" class="subject-card">
                    <x-note-icon :subject="$subjects[$subject]"/>
                    <span class="grow">
                        <strong>{{ $test['title'] }}</strong>
                        <span class="metadata">{{ count($test['questions']) }} questions</span>
                    </span>
                    <x-icon name="arrow"/>
                </a>
            @endforeach
        </div>
        @if($subject === 'history')
            <a class="text-link mt-6" href="{{ route('practice.history.part-three') }}">Download the free History Part III written practice pack <x-icon name="arrow"/></a>
        @endif
    </section>
@endsection
