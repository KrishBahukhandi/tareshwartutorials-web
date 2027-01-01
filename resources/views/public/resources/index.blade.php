@extends('layouts.public')
@section('title', 'Class '.$classLevel.($subject ? ' '.$subject : '').' NCERT Notes')
@section('description', 'Read free Class '.$classLevel.($subject ? ' '.$subject : '').' notes by chapter or download the PDFs for offline revision.')
@section('canonical', route('notes.index', array_filter(['class' => $classLevel, 'subject' => $subject])))
@push('head')
    @if($subjects->isEmpty() || ($subject && !$subjects->has($subject)))<meta name="robots" content="noindex">@endif
@endpush
@section('content')
    <div class="page-heading">
        <x-breadcrumbs :level="$classLevel"/>
        <h1>Class {{ $classLevel }} {{ $subject }} notes</h1>
        @if($subject)
            <a class="text-link mt-4" href="{{ route('notes.index', ['class' => $classLevel]) }}">All Class {{ $classLevel }} subjects <x-icon name="arrow"/></a>
        @endif
    </div>
    @if($practiceSubject !== false || ($classLevel === '10' && $subject === 'Economics'))
        <div class="mb-6 flex flex-wrap gap-x-5 gap-y-2">
            @if($practiceSubject !== false)
                <a class="text-link" href="{{ route('practice.index', ['class' => $classLevel, 'subject' => $practiceSubject]) }}">Class {{ $classLevel }} {{ $subject }} practice <x-icon name="arrow"/></a>
            @endif
            @if($classLevel === '12' && $subject === 'History')
                <a class="text-link" href="{{ route('practice.history.part-three') }}">Free Class 12 History Part III practice pack <x-icon name="arrow"/></a>
            @elseif($classLevel === '10' && $subject === 'Economics')
                <a class="text-link" href="{{ route('projects.consumer-rights') }}">Free Class 10 Consumer Rights project worksheet <x-icon name="arrow"/></a>
            @endif
        </div>
    @endif
    @if($syllabus && (!$subject || isset($syllabus[$subject])))
        <details class="mb-8 max-w-[820px] rounded-xl border border-(--line) bg-(--surface) px-4 py-3 sm:px-6">
            <summary class="cursor-pointer font-semibold">CBSE Class {{ $classLevel }} syllabus check for 2026–27</summary>
            <dl class="mt-4 divide-y divide-(--line)">
                @foreach($subject ? [$subject => $syllabus[$subject]] : $syllabus as $name => $entry)
                    <div class="py-4">
                        <dt class="font-bold">{{ $name }}</dt>
                        <dd class="mt-2">{{ $entry['coverage'] }}</dd>
                        <dd class="mt-2 muted">{{ $entry['gaps'] }}</dd>
                        <dd class="mt-2"><a class="text-link" href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/{{ $entry['source'] }}_SecP2_2026-27.pdf">Official {{ $name }} syllabus</a></dd>
                    </div>
                @endforeach
            </dl>
        </details>
    @endif
    @if($prescribed->isNotEmpty())
        <section class="mt-8" aria-labelledby="prescribed-chapters">
            <h2 id="prescribed-chapters" class="mb-4">CBSE Class {{ $classLevel }} chapters</h2>
            <x-note-list :notes="$prescribed" compact class="chapter-list"/>
        </section>
        @if($supplementary->isNotEmpty())
            <section class="mt-12" aria-labelledby="supplementary-notes">
                <h2 id="supplementary-notes" class="mb-4">Foundation and supplementary notes</h2>
                <x-note-list :notes="$supplementary" compact class="chapter-list"/>
            </section>
        @endif
    @elseif($subject && $subjects->has($subject))
        <x-note-list :notes="$subjects->get($subject)" compact class="chapter-list"/>
    @elseif(!$subject && $subjects->isNotEmpty())
        <div class="subject-grid">
            @foreach($subjects as $name => $items)
                <a class="subject-card" href="{{ route('notes.index', ['class' => $classLevel, 'subject' => $name]) }}">
                    <x-note-icon :subject="$name"/>
                    <span class="grow">
                        <strong>{{ $name }}</strong>
                        <span class="metadata">{{ $items->count() }} {{ Str::plural('note', $items->count()) }}</span>
                    </span>
                    <x-icon name="arrow"/>
                </a>
            @endforeach
        </div>
    @else
        <p>No notes have been published here yet.</p>
        <a class="text-link mt-4" href="{{ route('home') }}">Browse other classes <x-icon name="arrow"/></a>
    @endif
@endsection
