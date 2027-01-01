@extends('layouts.public')

@section('title', $test['title'].(isset($test['difficulty']) ? ' · '.ucfirst($test['difficulty']) : '').' | '.($className ?? 'Class 12').' '.$subjectName.' Practice')
@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <div class="page-heading max-w-[820px]">
        <a class="text-link mb-4" href="{{ route('practice.index', ['class' => $classLevel ?? null, 'subject' => $subject, 'mode' => $test['mode']]).(isset($test['chapter_slug']) ? '#'.$test['chapter_slug'] : '') }}">← Choose another test</a>
        <h1 lang="{{ $subject === 'hindi' && $test['mode'] === 'chapter' ? 'hi' : 'en' }}">{{ $test['title'] }}</h1>
        <div class="metadata">
            <span>{{ $className ?? 'Class 12' }} {{ $subjectName }}</span>
            @if($test['mode'] === 'full')
                <span>{{ isset($test['difficulty']) ? ucfirst($test['difficulty']).' · ' : '' }}Full syllabus</span>
            @else
                <span>{{ isset($test['difficulty']) ? ucfirst($test['difficulty']).' assignment' : 'Chapter-wise' }}</span>
            @endif
            @if($test['section'])<span lang="{{ $subject === 'hindi' ? 'hi' : 'en' }}">{{ $test['section'] }}</span>@endif
        </div>
        @if(isset($test['chapter_count']))
            <p class="mt-3">Covers all {{ $test['chapter_count'] }} theory chapters. Your results include a score for each chapter.</p>
        @elseif(isset($test['topics']))
            <p class="mt-3">{{ $test['topics'] }}</p>
        @endif
    </div>

    <form method="post" action="{{ isset($publication) ? route('practice.assignments.start', $publication) : route('practice.tests.start', [$subject, $assignment]) }}" class="mb-12 grid max-w-[640px] gap-4 rounded-2xl border border-(--line) bg-(--surface) p-4 sm:p-6">
        @csrf
        @isset($publication)
            <input type="hidden" name="version" value="{{ $version }}">
            @error('version')<p role="alert">{{ $message }}</p>@enderror
        @endisset
        <h2>Test overview</h2>
        <dl class="grid grid-cols-2 gap-3">
            <div class="rounded-xl border border-(--line) bg-(--bg) p-4">
                <dt class="muted text-sm">Questions</dt>
                <dd class="mt-1 text-2xl font-bold">{{ count($test['questions']) }}</dd>
            </div>
            <div class="rounded-xl border border-(--line) bg-(--bg) p-4">
                <dt class="muted text-sm">Total marks</dt>
                <dd class="mt-1 text-2xl font-bold">{{ count($test['questions']) }}</dd>
            </div>
        </dl>
        <p>Choose one answer per question. Each correct answer earns one mark. Review your choices before submitting to see your score and explanations.</p>
        @if($emailAvailable)
            <h2>Email your result</h2>
            <p class="muted">Adults can send a copy of the score to their own inbox. If you’re under 18, ask a parent or guardian to enter their details.</p>
            <div class="grid gap-2">
                <label for="recipient-name" class="font-semibold">Name</label>
                <input id="recipient-name" name="name" type="text" autocomplete="given-name" maxlength="60" required value="{{ old('name') }}" class="min-h-11 rounded-lg border border-(--line) bg-(--bg) px-3">
                @error('name') <p role="alert" class="font-semibold">{{ $message }}</p> @enderror
            </div>
            <div class="grid gap-2">
                <label for="result-email" class="font-semibold">Result email</label>
                <input id="result-email" name="email" type="email" autocomplete="email" maxlength="254" required value="{{ old('email') }}" class="min-h-11 rounded-lg border border-(--line) bg-(--bg) px-3">
            </div>
            <label class="flex min-h-11 items-center gap-3">
                <input type="checkbox" name="adult_recipient" value="1" required @checked(old('adult_recipient')) class="size-5 shrink-0 accent-(--accent)">
                I’m 18 or older and this is my email address.
            </label>
            @error('adult_recipient') <p role="alert" class="font-semibold">{{ $message }}</p> @enderror
            <p class="muted">We use these details to send this score. <a class="text-link" href="{{ route('privacy') }}">Privacy policy</a></p>
        @endif
        @error('email') <p role="alert" class="font-semibold">{{ $message }}</p> @enderror
        <div class="flex flex-wrap gap-3">
            @if($emailAvailable)
                <button class="button" type="submit" name="delivery" value="email">Start and email my score <x-icon name="arrow"/></button>
            @endif
            <button class="button @if($emailAvailable) secondary @endif" type="submit" name="delivery" value="screen" formnovalidate>
                {{ $emailAvailable ? 'Start without email' : 'Start test' }} <x-icon name="arrow"/>
            </button>
        </div>
    </form>

    @if($test['note_id'])
        <p class="mb-12"><a class="text-link" href="{{ route('notes.show', $test['note_id']) }}">{{ in_array($subject, ['biology', 'english', 'hindi'], true) ? 'Review the study notes' : 'Review the chapter notes' }} <x-icon name="arrow"/></a></p>
    @endif
@endsection
