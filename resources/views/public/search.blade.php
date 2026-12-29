@extends('layouts.public')
@section('title', 'Search notes')
@section('description', 'Search Tareshwar Tutorials notes by class, subject or chapter.')
@push('head')
    <meta name="robots" content="noindex,follow">
@endpush
@section('content')
    <div class="page-heading">
        <h1>{{ $query === '' ? 'All notes' : 'Search notes' }}</h1>
        <x-search-form :query="$query"/>
    </div>
    @if($notes->count())
        <p class="muted mb-4">{{ $notes->total() }} {{ Str::plural('note', $notes->total()) }} @if($query !== '') for “{{ $query }}” @endif</p>
        <x-note-list :notes="$notes"/>
        <div class="mt-8">{{ $notes->links() }}</div>
    @else
        <p>No matching notes. Try a subject, a chapter title or a class number.</p>
        <a class="text-link mt-4" href="{{ route('search') }}">Browse all notes <x-icon name="arrow"/></a>
    @endif
@endsection
