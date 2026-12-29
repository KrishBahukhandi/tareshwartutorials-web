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
