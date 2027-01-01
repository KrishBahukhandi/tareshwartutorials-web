@extends('admin.practice.layout')

@section('title', 'Practice results')

@section('content')
    <h1>Practice results</h1>
    @if($unavailable ?? false)
        <p role="status" class="mt-5 rounded-xl border border-slate-200 bg-white p-5">Saved results are temporarily unavailable. Try again later.</p>
    @else
        @php
            $url = route('practice-admin.results', absolute: false);
            $biology = $classLevel === '12' && $subject === 'biology';
        @endphp
        <nav aria-label="Class and subject" class="mt-5 flex flex-wrap gap-2 text-sm font-semibold">
            <a href="{{ $url }}" @if($biology) aria-current="page" @endif
               class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-violet-800 aria-[current=page]:bg-violet-100">Class 12 Biology</a>
            @foreach($topics as $topic)
                @continue($topic->class_level === '12' && $topic->subject_slug === 'biology')
                <a href="{{ route('practice-admin.results', ['class' => $topic->class_level, 'subject' => $topic->subject_slug], false) }}"
                   @if($classLevel === $topic->class_level && $subject === $topic->subject_slug) aria-current="page" @endif
                   class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-violet-800 aria-[current=page]:bg-violet-100">{{ $topic->class_name }} {{ $topic->subject_name }}</a>
            @endforeach
        </nav>

        <dl class="mt-6 grid gap-3 sm:grid-cols-3">
            @foreach(['Completed attempts' => $summary->completions, 'Average score' => $summary->completions ? round($summary->average).'%' : '—', 'Best score' => $summary->completions ? round($summary->best).'%' : '—'] as $label => $value)
                <div class="flex flex-col-reverse gap-1 rounded-xl border border-slate-200 bg-white p-4">
                    <dt class="text-sm font-medium text-slate-600">{{ $label }}</dt>
                    <dd class="text-2xl font-bold text-slate-900">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>

        @if($summary->completions)
            @foreach(['tests' => $tests, 'recent' => $attempts] as $section => $rows)
                <section id="{{ $section }}" class="mt-8 scroll-mt-6">
                    <h2>{{ $section === 'tests' ? 'Results by test' : 'Recent attempts' }}</h2>
                    <ul class="mt-4 divide-y divide-slate-100 rounded-2xl border border-slate-200 bg-white text-sm">
                        @foreach($rows as $item)
                            <li class="flex flex-wrap items-center justify-between gap-3 p-4 sm:px-6">
                                <div class="min-w-0 wrap-anywhere">
                                    <p class="font-semibold text-slate-950">{{ $item->title }}</p>
                                    <p class="mt-1 text-slate-600">
                                        {{ $item->mode === 'chapter' ? 'Chapter-wise' : 'Full syllabus' }}
                                        @if($item->difficulty) · {{ ucfirst($item->difficulty) }} @endif
                                        @if(isset($item->assignment_version)) · Version {{ $item->assignment_version }} @endif
                                    </p>
                                </div>
                                <div class="text-sm">
                                    @if($section === 'tests')
                                        <p class="font-semibold">{{ round($item->average) }}% average</p>
                                        <p class="text-slate-600">{{ $item->completions }} {{ Str::plural('completion', (int) $item->completions) }}</p>
                                    @else
                                        <p class="font-semibold">{{ $item->score }} / {{ $item->total }} · {{ round($item->score * 100 / $item->total) }}%</p>
                                        <time class="text-slate-600" datetime="{{ \Illuminate\Support\Carbon::parse($item->completed_at)->utc()->toIso8601String() }}">{{ \Illuminate\Support\Carbon::parse($item->completed_at)->utc()->format('j M Y, H:i') }} UTC</time>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    @if($rows->hasPages())
                        <nav class="mt-4 flex gap-5 text-sm font-semibold text-violet-800" aria-label="{{ $section === 'tests' ? 'Test results pages' : 'Recent attempt pages' }}">
                            @unless($rows->onFirstPage()) <a href="{{ $rows->previousPageUrl() }}#{{ $section }}">Previous</a> @endunless
                            @if($rows->hasMorePages()) <a href="{{ $rows->nextPageUrl() }}#{{ $section }}">Next</a> @endif
                        </nav>
                    @endif
                </section>
            @endforeach
        @else
            <p class="mt-6 rounded-xl border border-slate-200 bg-white p-5 text-slate-600">Completed student tests will appear here.</p>
        @endif
    @endif
@endsection
