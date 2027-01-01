@extends('layouts.public')

@section('title', 'My practice progress')
@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <div class="page-heading max-w-[900px]">
        <a href="{{ route('practice.index') }}" class="text-link mb-4">← Student Practice</a>
        <h1>My practice progress</h1>
        <p class="mt-3">Review scores saved in this browser. Clearing site cookies or switching browsers removes access to this history.</p>
    </div>

    @if($unavailable)
        <p role="status" class="mb-10 rounded-xl border border-(--line) p-5">Your saved scores are temporarily unavailable. Try again later.</p>
    @elseif(empty($summary->completions))
        <p class="mb-10 rounded-xl border border-(--line) p-5">Your first score will appear here after you complete a practice test.</p>
    @else
        <dl class="mb-8 grid max-w-[900px] grid-cols-3 gap-3 rounded-2xl bg-(--hero) p-4 sm:p-6">
            @foreach(['Tests completed' => $summary->completions, 'Average score' => round($summary->average).'%', 'Best score' => round($summary->best).'%'] as $label => $value)
                <div class="flex flex-col gap-1">
                    <dt class="text-sm">{{ $label }}</dt>
                    <dd class="text-2xl font-bold">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
        <section class="mb-12 max-w-[900px]" aria-labelledby="practice-history">
            <h2 id="practice-history">Score history</h2>
            <ul class="mt-4 divide-y divide-(--line) rounded-2xl border border-(--line) bg-(--surface)">
                @foreach($attempts as $item)
                    <li class="flex flex-wrap items-center justify-between gap-3 p-4 sm:px-6">
                        <div class="min-w-0 wrap-anywhere">
                            <p class="font-semibold">{{ $item->title }}</p>
                            <p class="metadata">{{ $item->class_name }} · {{ $item->subject_name }} @if($item->difficulty) · {{ ucfirst($item->difficulty) }} @endif</p>
                            <time class="muted text-sm" datetime="{{ \Illuminate\Support\Carbon::parse($item->completed_at)->utc()->toIso8601String() }}">{{ \Illuminate\Support\Carbon::parse($item->completed_at)->utc()->format('j M Y') }}</time>
                        </div>
                        <p class="text-sm font-bold">{{ $item->score }} / {{ $item->total }} · {{ round($item->score * 100 / $item->total) }}%</p>
                    </li>
                @endforeach
            </ul>
            @if($attempts->hasPages())
                <nav class="mt-4 flex gap-4" aria-label="Score history pages">
                    @unless($attempts->onFirstPage()) <a class="text-link" href="{{ $attempts->previousPageUrl() }}">Previous</a> @endunless
                    @if($attempts->hasMorePages()) <a class="text-link" href="{{ $attempts->nextPageUrl() }}">Next</a> @endif
                </nav>
            @endif
        </section>
    @endif
@endsection
