@props(['active' => null])

<details @class(['notes-menu', 'notes-menu-current' => $active !== null])>
    <summary>Notes <x-icon name="chevron"/></summary>
    <ul class="notes-menu-links">
        @foreach(array_keys(\App\Models\FreeResource::ncertSubjectsByClass()) as $level)
            <li>
                <a href="{{ route('notes.index', ['class' => $level]) }}" @if((string) $active === (string) $level) aria-current="page" @endif>Class {{ $level }}</a>
            </li>
        @endforeach
    </ul>
</details>
