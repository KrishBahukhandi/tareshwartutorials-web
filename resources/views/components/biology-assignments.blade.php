@props(['chapters'])

@php
    $units = collect($chapters)->groupBy('section', preserveKeys: true);
    $levels = App\Support\PracticeCatalog::DIFFICULTIES;
@endphp

<section class="home-section max-w-[1040px]" aria-labelledby="biology-assignments">
    <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
        <h2 id="biology-assignments">Biology chapter assignments</h2>
        <div class="flex flex-wrap gap-x-4 gap-y-1">
            <a class="text-link text-sm" href="{{ route('practice.index', ['class' => 12, 'subject' => 'biology', 'mode' => 'full']) }}">Full-syllabus tests <x-icon name="arrow"/></a>
            <a class="text-link text-sm" href="{{ route('notes.index', ['class' => 12, 'subject' => 'Biology']) }}">Browse Biology notes <x-icon name="arrow"/></a>
        </div>
    </div>
    <p class="muted mt-1 text-sm">Six questions in each free assignment.</p>
    <dl class="mt-4 grid gap-3 rounded-2xl border border-(--line) bg-(--surface) p-4 sm:grid-cols-3 sm:p-5">
        @foreach($levels as $level)
            <div class="flex flex-wrap items-baseline gap-x-2 sm:block">
                <dt class="font-semibold">{{ $level['label'] }}</dt>
                <dd class="muted text-sm">{{ $level['description'] }}</dd>
            </div>
        @endforeach
    </dl>

    <nav class="mt-5 flex flex-wrap gap-x-4 gap-y-2" aria-label="Jump to a Biology unit">
        @foreach($units as $unit => $unitChapters)
            <a class="text-link py-1 text-sm" href="#biology-{{ Str::slug($unit) }}">{{ $unit }}</a>
        @endforeach
    </nav>

    @foreach($units as $unit => $unitChapters)
        <section class="mt-7 scroll-mt-6" aria-labelledby="biology-{{ Str::slug($unit) }}">
            <h3 id="biology-{{ Str::slug($unit) }}" class="mb-3 text-lg font-semibold">{{ $unit }}</h3>
            <div class="grid gap-3 md:grid-cols-2">
                @foreach($unitChapters as $slug => $chapter)
                    <article id="{{ $slug }}" class="flex min-w-0 scroll-mt-6 flex-col rounded-2xl border border-(--line) bg-(--surface) p-4 sm:p-5" aria-labelledby="title-{{ $slug }}">
                        <h4 class="font-semibold" id="title-{{ $slug }}">{{ $chapter['title'] }}</h4>
                        <p class="muted mt-1 mb-4 grow text-sm">{{ $chapter['topics'] }}</p>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach($levels as $difficulty => $level)
                                <a class="button secondary justify-center px-2! text-sm"
                                   href="{{ route('practice.tests.show', ['biology', $slug.'-'.$difficulty]) }}"
                                   aria-label="{{ $level['label'] }} — {{ $chapter['title'] }}">{{ $level['label'] }}</a>
                            @endforeach
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endforeach
</section>
