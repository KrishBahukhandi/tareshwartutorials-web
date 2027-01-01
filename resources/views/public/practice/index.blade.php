@extends('layouts.public')

@section('title', 'Student Practice')
@section('description', 'Find published practice assignments by class, subject and test type.')
@section('canonical', route('practice.index'))

@section('content')
    <section class="mt-6 max-w-[1040px] sm:mt-8" aria-labelledby="practice-heading">
        <div class="flex flex-wrap items-baseline justify-between gap-3">
            <h1 id="practice-heading">Student Practice</h1>
            <a class="text-link" href="{{ route('practice.progress') }}">My progress <x-icon name="arrow"/></a>
        </div>

        <form action="{{ route('practice.index') }}" method="get" data-practice-filters
              class="mt-5 grid items-end gap-4 rounded-2xl border border-(--line) bg-(--surface) p-4 sm:grid-cols-2 sm:p-6 lg:grid-cols-[1fr_1.3fr_1fr_auto]">
            @php($select = 'min-h-11 w-full min-w-0 rounded-lg border border-(--line) bg-(--bg) px-3 font-normal')
            <div class="grid min-w-0 gap-2">
                <label for="practice-class" class="font-semibold">Class</label>
                <select id="practice-class" name="class" class="{{ $select }}" required>
                    <option value="">Choose class</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->class_level }}" @selected($classLevel === $class->class_level)>{{ $class->class_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid min-w-0 gap-2">
                <label for="practice-subject" class="font-semibold">Subject</label>
                <select id="practice-subject" name="subject" class="{{ $select }}" required>
                    <option value="">Choose subject</option>
                    @foreach($classes as $class)
                        @if($subjects->has($class->class_level))
                            <optgroup label="{{ $class->class_name }}" data-class="{{ $class->class_level }}">
                                @foreach($subjects->get($class->class_level) as $option)
                                    <option value="{{ $option->subject_slug }}" @selected($subject === $option->subject_slug && $classLevel === $option->class_level)>{{ $option->subject_name }}</option>
                                @endforeach
                            </optgroup>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="grid min-w-0 gap-2">
                <label for="practice-mode" class="font-semibold">Test type</label>
                <select id="practice-mode" name="mode" class="{{ $select }}" required>
                    <option value="chapter" @selected($mode === 'chapter')>Chapter-wise</option>
                    <option value="full" @selected($mode === 'full')>Full syllabus</option>
                </select>
            </div>
            <button class="button justify-center disabled:opacity-60" type="submit" @disabled($classes->isEmpty())>Show tests <x-icon name="arrow"/></button>
        </form>

        @if($unavailable)
            <p class="mt-6" role="status">Practice tests are temporarily unavailable. Try again later.</p>
        @elseif($classes->isEmpty())
            <p class="mt-6" role="status">No practice classes are available yet.</p>
        @elseif($chapters !== null)
            <section class="home-section" aria-labelledby="practice-chapters">
                <h2 id="practice-chapters">Choose a chapter</h2>
                @if($chapters->isEmpty())
                    <p class="mt-3" role="status">No chapters have been added to this subject yet.</p>
                @else
                    <ul class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach($chapters as $option)
                            <li>
                                <a class="subject-card" href="{{ route('practice.index', $filters + ['chapter' => $option->slug]) }}">
                                    <span class="min-w-0 grow wrap-anywhere">
                                        <span class="muted mb-1 block text-sm">Chapter {{ $option->number }}</span>
                                        <strong>{{ $option->title }}</strong>
                                    </span>
                                    <x-icon name="arrow"/>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @elseif($assignments === null)
            <p class="mt-6 muted">Choose a class, subject and test type, then select Show tests.</p>
        @else
            <section class="home-section" aria-labelledby="published-assignments">
                @if($chapter)
                    <a class="text-link mb-3" href="{{ route('practice.index', $filters) }}">← All chapters</a>
                @endif
                <h2 id="published-assignments">{{ $chapter ? 'Chapter '.$chapter->number.' · '.$chapter->title : 'Full syllabus assignments' }}</h2>
                @if($assignments->isEmpty())
                    <p class="mt-3" role="status">{{ $chapter ? 'No assignments have been published for this chapter yet.' : 'No assignments have been published for this selection.' }}</p>
                @else
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach($assignments as $item)
                            <a class="subject-card" href="{{ route('practice.assignments.show', $item->id) }}">
                                <span class="min-w-0 grow wrap-anywhere">
                                    <strong>{{ $item->title }}</strong>
                                    <span class="metadata"><span>{{ ucfirst($item->difficulty) }}</span><span>{{ $item->question_count }} {{ Str::plural('question', (int) $item->question_count) }}</span></span>
                                </span>
                                <x-icon name="arrow"/>
                            </a>
                        @endforeach
                    </div>
                @endif
                @if($assignments->hasPages())
                    <nav class="mt-5 flex gap-5" aria-label="Assignment pages">
                        @unless($assignments->onFirstPage()) <a class="text-link" href="{{ $assignments->previousPageUrl() }}">Previous</a> @endunless
                        @if($assignments->hasMorePages()) <a class="text-link" href="{{ $assignments->nextPageUrl() }}">Next</a> @endif
                    </nav>
                @endif
            </section>
        @endif
    </section>
@endsection
