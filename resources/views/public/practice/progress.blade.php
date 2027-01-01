@extends('layouts.public')

@section('title', 'My practice progress')
@push('head')
    <meta name="robots" content="noindex">
@endpush

@section('content')
    <div class="page-heading max-w-[900px]">
        <a href="{{ route('practice.index') }}" class="text-link mb-4">← Student Practice</a>
        <h1>My practice progress</h1>
        @if($signedIn)
            <p class="mt-3">Sign in with the same Google account on another device to see these scores.</p>
        @else
            <p class="mt-3">Guest scores are saved to this browser. Clearing cookies removes access to this history.</p>
        @endif
    </div>

    @if($signedIn || $googleEnabled)
        <section class="mb-8 max-w-[900px] rounded-2xl border border-(--line) bg-(--surface) p-4 sm:p-6" aria-label="Practice account">
            <div class="flex flex-wrap items-center justify-between gap-4">
                @if($signedIn)
                    <p class="font-semibold">Signed in with Google</p>
                    <form method="post" action="{{ route('practice.progress.sign-out') }}">
                        @csrf
                        <button type="submit" class="button secondary">Sign out</button>
                    </form>
                @else
                    <p class="font-semibold">Sync your progress across devices</p>
                    <form method="post" action="{{ route('practice.google.sign-in') }}">
                        @csrf
                        <button type="submit" class="button">Sign in with Google</button>
                    </form>
                @endif
            </div>
            @if($canImport)
                <details class="mt-4 border-t border-(--line) pt-4">
                    <summary class="cursor-pointer font-semibold">Import scores from this browser</summary>
                    <form method="post" action="{{ route('practice.progress.import') }}" class="mt-3 grid justify-items-start gap-3">
                        @csrf
                        <p>Move this browser’s guest scores into your Google-linked account.</p>
                        <label class="flex gap-2">
                            <input type="checkbox" name="confirm_import" value="1" class="mt-1 size-4" required>
                            <span>These guest scores belong to me.</span>
                        </label>
                        <button type="submit" class="button secondary">Import my scores</button>
                    </form>
                </details>
            @endif
            @if(session('practice_account_status'))
                <p class="mt-4" role="status">{{ session('practice_account_status') }}</p>
            @endif
            @error('account')
                <p class="mt-4" role="alert">{{ $message }}</p>
            @enderror
        </section>
    @endif

    @if($unavailable)
        <p role="status" class="mb-10 rounded-xl border border-(--line) p-5">Your saved scores are temporarily unavailable. Try again later.</p>
    @elseif(empty($summary->completions))
        <p class="mb-10 rounded-xl border border-(--line) p-5">{{ $signedIn ? 'Your account has no saved scores yet.' : 'Your first score will appear here after you complete a practice test.' }}</p>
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
