@props(['notes', 'compact' => false])
<ul {{ $attributes->class('note-list') }}>
    @foreach($notes as $note)
        @php
            $chapter = $note->class_level !== '10' && $note->getKey() !== 212
                ? (\App\Support\BundledChapters::catalog()[$note->getKey()] ?? [])
                : [];
            $chapterLabel = match ($chapter['curriculum_label'] ?? null) {
                'CBSE chapter' => $note->chapter,
                'Class XII study guide' => null,
                default => isset($chapter['slug']) ? ($chapter['curriculum_label'] ?? null) : $note->chapter,
            };
        @endphp
        <li>
            <a href="{{ route('notes.show', $note) }}" class="note-row">
                <x-note-icon :subject="$note->subject"/>
                <span class="min-w-0 grow">
                    <strong>{{ $note->displayTitle() }}</strong>
                    <span class="metadata">
                        @unless($compact)
                            <span>{{ $note->classLabel() }}</span>
                            <span>{{ $note->subject }}</span>
                        @endunless
                        @if($chapterLabel)<span>{{ $chapterLabel }}</span>@endif
                    </span>
                </span>
                <x-icon name="chevron"/>
            </a>
        </li>
    @endforeach
</ul>
