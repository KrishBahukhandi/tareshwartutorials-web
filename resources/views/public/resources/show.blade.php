@extends('layouts.public')
@php
    $preview = $preview ?? false;
    $title = $freeResource->displayTitle();
    $summary = $freeResource->description ?: "{$title} revision notes for {$freeResource->classLabel()} {$freeResource->subject}.";
    $chapter = $freeResource->chapterSlug();
    $curriculumLabel = $chapter ? (\App\Support\BundledChapters::catalog()[$freeResource->getKey()]['curriculum_label'] ?? null) : null;
    $schoolLevel = match ($curriculumLabel) {
        'Class XI foundation' => 'Class 11',
        'Class XII material' => 'Class 12',
        default => $freeResource->classLabel(),
    };
    $pdf = route('notes.download', [$freeResource, 'preview' => 1]);
    if ($preview) {
        $pdf = $chapter ? route('admin.resources.preview', [$freeResource, 'pdf' => 1]) : $freeResource->fileUrl();
    }
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'LearningResource',
        'name' => $title,
        'description' => Str::limit($summary, 220),
        'educationalLevel' => $schoolLevel,
        'about' => $freeResource->subject,
        'learningResourceType' => $chapter ? 'Chapter notes' : 'Revision notes',
        'isAccessibleForFree' => true,
        'url' => route('notes.show', $freeResource),
        'provider' => ['@type' => 'EducationalOrganization', 'name' => 'Tareshwar Tutorials', 'url' => route('home')],
    ];
@endphp
@section('title', $title.' | '.$schoolLevel.' '.$freeResource->subject.' Notes')
@section('description', Str::limit($summary, 160))
@section('og_type', 'article')
@push('head')
    <script type="application/ld+json">{!! Illuminate\Support\Js::encode($schema) !!}</script>
@endpush
@section('content')
    <div class="reader-layout">
        <article>
            <div class="page-heading">
                <x-breadcrumbs :level="$freeResource->class_level" :subject="$freeResource->subject"/>
                @if($preview)<p class="muted">Admin preview</p>@endif
                <h1>{{ $title }}</h1>
                <div class="metadata">
                    <span>{{ $schoolLevel }}</span><span>{{ $freeResource->subject }}</span>
                    @if($freeResource->chapter && (!$chapter || $curriculumLabel === 'CBSE chapter' || $freeResource->class_level === '10' || $freeResource->getKey() === 212))<span>{{ $freeResource->chapter }}</span>@endif
                    @if($freeResource->board)<span>{{ $freeResource->board }}</span>@endif
                </div>
            </div>
            @if($freeResource->description && !$chapter)
                <p class="summary">{{ $freeResource->description }}</p>
            @endif
            <div class="flex flex-wrap gap-3 mb-5">
                <a class="button" data-open-pdf href="{{ $pdf }}" target="_blank" rel="noopener">
                    <x-icon name="book"/> Open PDF
                </a>
                @if(!$preview)
                    <a class="button secondary" href="{{ route('notes.download', $freeResource) }}">
                        <x-icon name="download"/> Download PDF
                    </a>
                @endif
            </div>
            <div class="reader" hidden>
                <div class="flex justify-between items-center gap-2 p-3">
                    <a class="text-link" href="{{ $pdf }}" target="_blank" rel="noopener">Open in a new tab <x-icon name="arrow"/></a>
                    <button class="round-button" type="button" data-close-pdf aria-label="Close PDF"><x-icon name="close"/></button>
                </div>
                <iframe title="{{ $title }} PDF"></iframe>
            </div>
            @if($chapter)
                <div class="revision">
                    @include('public.revision.'.$chapter)
                    <a class="text-link mt-8 print:hidden" href="#content">Back to top ↑</a>
                </div>
            @endif
        </article>
        @if($chapter || $related->isNotEmpty())
            <aside>
                @if($chapter)
                    <nav aria-label="Chapter contents" class="chapter-nav">
                        <h2>In this chapter</h2>
                        @yield('outline')
                    </nav>
                @endif
                @if($related->isNotEmpty())
                    <h2>More {{ $freeResource->subject }} notes</h2>
                    <x-note-list :notes="$related" compact/>
                @endif
            </aside>
        @endif
    </div>
@endsection
