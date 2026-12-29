@props(['level', 'subject' => null])
<nav class="crumbs" aria-label="Breadcrumb">
    <a href="{{ route('home') }}">Home</a>
    <x-icon name="chevron"/>
    <a href="{{ route('notes.index', ['class' => $level]) }}">Class {{ $level }}</a>
    @if($subject)
        <x-icon name="chevron"/>
        <a href="{{ route('notes.index', ['class' => $level, 'subject' => $subject]) }}">{{ $subject }}</a>
    @endif
</nav>
