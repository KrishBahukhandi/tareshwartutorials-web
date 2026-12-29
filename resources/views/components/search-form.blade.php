@props(['query' => ''])
<form role="search" method="GET" action="{{ route('search') }}" class="note-search">
    <x-icon name="search"/>
    <input type="search" name="search" aria-label="Search notes by subject or chapter" maxlength="120"
        placeholder="Search by subject or chapter" value="{{ $query }}" autocomplete="off">
    <button class="button" type="submit" aria-label="Search notes"><span>Search</span><x-icon name="arrow"/></button>
</form>
