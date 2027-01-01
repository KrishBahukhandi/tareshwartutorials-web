@extends('layouts.public')
@section('title', 'Free NCERT Notes for Classes 10, 11 and 12')
@section('description', 'Find free chapter-wise NCERT notes for Classes 10, 11 and 12. Read online or download a PDF for revision.')
@section('content')
    <section class="hero">
        <img class="hero-photo" src="{{ asset('images/study-desk.webp') }}" width="1080" height="720" alt="" fetchpriority="high">
        <div class="hero-copy">
            <h1>Free NCERT <em>notes</em></h1>
            <p>Chapter-wise notes for Classes 10, 11 and 12. Read online or download the PDF.</p>
            <x-search-form/>
        </div>
    </section>

    <section class="home-section" aria-labelledby="browse">
        <h2 id="browse">Browse by class</h2>
        <div class="class-grid">
            @foreach(['10', '11', '12'] as $level)
                @php
                    $notes = $classes->get($level, collect());
                    $subjectCount = $notes->unique('subject')->count();
                @endphp
                <a href="{{ route('notes.index', ['class' => $level]) }}" class="class-card level-{{ $level }}">
                    <span class="book-cover" aria-hidden="true"><span>{{ $level }}</span></span>
                    <span class="grow">
                        <strong>Class {{ $level }}</strong>
                        <span class="metadata">
                            @if($notes->isNotEmpty())
                                <span>{{ $subjectCount }} {{ Str::plural('subject', $subjectCount) }}</span>
                                <span>{{ $notes->count() }} {{ Str::plural('note', $notes->count()) }}</span>
                            @else
                                <span>Browse subjects</span>
                            @endif
                        </span>
                    </span>
                    <x-icon name="arrow"/>
                </a>
            @endforeach
        </div>
    </section>
    <section class="home-section" aria-labelledby="free-practice">
        <div class="section-heading">
            <h2 id="free-practice">Free practice and worksheets</h2>
            <a class="text-link" href="{{ route('practice.index') }}">Browse practice tests <x-icon name="arrow"/></a>
        </div>
        <div class="mt-4 grid max-w-[980px] gap-3 sm:grid-cols-2">
            <a class="subject-card" href="{{ route('practice.history.part-three') }}">
                <x-note-icon subject="History"/>
                <span class="grow">
                    <strong>Class 12 History practice pack</strong>
                    <span class="metadata">Part III questions, answers and timed practice</span>
                </span>
                <x-icon name="arrow"/>
            </a>
            <a class="subject-card" href="{{ route('projects.consumer-rights') }}">
                <x-note-icon subject="Economics"/>
                <span class="grow">
                    <strong>Class 10 Consumer Rights worksheet</strong>
                    <span class="metadata">Project planner and printable evidence table</span>
                </span>
                <x-icon name="arrow"/>
            </a>
        </div>
    </section>
    @if($featured->isNotEmpty())
        <section class="home-section" aria-labelledby="featured">
            <div class="section-heading">
                <h2 id="featured">Popular notes</h2>
                <a href="{{ route('search') }}" class="text-link">All notes <x-icon name="arrow"/></a>
            </div>
            <x-note-list :notes="$featured" class="popular"/>
        </section>
    @endif
@endsection
