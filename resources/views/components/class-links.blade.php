@props(['active' => null])
@foreach(['10', '11', '12'] as $level)
    <a href="{{ route('notes.index', ['class' => $level]) }}" @if($active === $level) aria-current="page" @endif>Class {{ $level }}</a>
@endforeach
