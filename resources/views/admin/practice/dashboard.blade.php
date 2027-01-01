@extends('admin.practice.layout')

@section('title', 'Class 12 Biology')

@section('content')
        <section class="relative isolate overflow-hidden rounded-3xl bg-[#241e4e] px-6 py-7 text-white sm:px-10 sm:py-9">
            <svg viewBox="0 0 340 290" aria-hidden="true" class="absolute -top-5 -right-4 -z-10 hidden h-80 -rotate-12 lg:block">
                @for($i = 0; $i <= 32; $i++)
                    @php
                        $x = round(85 * sin($i * pi() / 12), 2);
                        $y = 8 * $i + 10;
                    @endphp
                    <path d="M{{ 169 + $x }} {{ $y }}H{{ 169 - $x }}" stroke="#9384df" stroke-width="2"/>
                    <circle cx="{{ 169 + $x }}" cy="{{ $y }}" r="4" fill="#90ead5"/>
                    <circle cx="{{ 169 - $x }}" cy="{{ $y }}" r="4" fill="#cabaFF"/>
                @endfor
            </svg>
            <p class="flex items-center gap-2 text-sm font-semibold text-violet-200"><span class="size-2 rounded-full bg-teal-300"></span> Practice overview</p>
            <h1 class="mt-3">Class 12 Biology</h1>
            <dl class="mt-7 grid max-w-2xl grid-cols-2 gap-5 sm:grid-cols-4">
                @foreach(['Chapters' => $chapters->count(), 'Chapter tests' => $chapterTests, 'Full tests' => $fullTests, 'Bank questions' => $totalQuestions] as $label => $value)
                    <div class="flex flex-col-reverse gap-1">
                        <dt class="text-sm text-violet-200">{{ $label }}</dt>
                        <dd class="text-3xl font-bold tracking-tight">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
        <section class="mt-9">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2>Assignment coverage</h2>
                    <p class="mt-1 text-sm text-slate-600">Select a question count to open the student test in a new tab.</p>
                </div>
                <nav aria-label="Test type" class="flex rounded-xl bg-slate-200/70 p-1 text-sm font-semibold text-slate-600">
                    @foreach(['chapter' => 'Chapter-wise', 'full' => 'Full syllabus'] as $mode => $label)
                        <a href="{{ route('practice-admin.dashboard', ['mode' => $mode], false) }}"
                            @if($showFull === ($mode === 'full')) aria-current="page" @endif
                            class="rounded-lg px-4 py-2 hover:text-violet-800 aria-[current=page]:bg-white aria-[current=page]:text-violet-800 aria-[current=page]:shadow-sm">{{ $label }}</a>
                    @endforeach
                </nav>
            </div>
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="hidden grid-cols-[minmax(0,1fr)_repeat(3,112px)] gap-3 border-b border-slate-200 bg-slate-100/60 px-6 py-3 text-center text-sm font-semibold text-slate-600 md:grid">
                    <span class="text-left">{{ $showFull ? 'Test' : 'Chapter' }}</span>
                    @foreach($levels as $level)<span>{{ $level['label'] }}</span>@endforeach
                </div>
                <ol class="divide-y divide-slate-100">
                    @foreach($showFull ? [(object) ['slug' => 'full-syllabus', 'title' => 'Full syllabus']] : $chapters as $chapter)
                        <li class="grid grid-cols-3 items-center gap-3 p-4 hover:bg-slate-50 md:grid-cols-[minmax(0,1fr)_repeat(3,112px)] md:px-6">
                            <div class="col-span-3 flex items-center gap-4 font-semibold md:col-span-1">
                                @if($showFull)
                                    <x-icon name="book" class="text-violet-600"/>
                                @else
                                    <span class="shrink-0 text-sm font-medium tabular-nums text-slate-500">{{ sprintf('%02d', $chapter->number) }}</span>
                                @endif
                                {{ $chapter->title }}
                            </div>
                            @foreach($levels as $key => $level)
                                @php($slug = $chapter->slug.'-'.$key)
                                @if(isset($counts[$slug]))
                                    <a href="{{ rtrim(config('app.url'), '/').route('practice.tests.show', ['biology', $slug], false) }}" target="_blank" rel="noopener noreferrer"
                                       aria-label="{{ $chapter->title }} · {{ $level['label'] }} · {{ $counts[$slug] }} questions"
                                       @class(['rounded-lg py-2 text-center text-sm font-semibold hover:underline',
                                         'bg-emerald-50 text-emerald-800' => $key === 'easy',
                                         'bg-amber-50 text-amber-900' => $key === 'medium',
                                         'bg-rose-50 text-rose-800' => $key === 'hard'])>
                                        <span class="block md:hidden">{{ $level['label'] }}</span>{{ $counts[$slug] }} Q
                                    </a>
                                @else
                                    <span class="text-center text-sm text-slate-500">Missing</span>
                                @endif
                            @endforeach
                        </li>
                    @endforeach
                </ol>
            </div>
            <p class="mt-4 text-sm text-slate-500">These counts cover the original Biology question bank. <a href="{{ route('practice-admin.assignments.index', absolute: false) }}#published" class="font-semibold text-violet-800 hover:underline">View published assignments</a></p>
        </section>
@endsection
