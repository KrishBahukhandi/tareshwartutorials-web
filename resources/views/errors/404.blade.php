@extends('layouts.public')
@section('title', isset($note) ? 'PDF unavailable' : 'Page unavailable')
@section('description', 'Browse NCERT notes by class or search for another chapter.')
@section('content')
    <div class="page-heading">
        @isset($note)
            <h1>PDF unavailable</h1>
            <p class="mt-4">We couldn’t open the PDF for {{ $note->displayTitle() }}.</p>
            <a class="text-link mt-4" href="{{ route('notes.show', $note) }}">Back to this chapter <x-icon name="arrow"/></a>
            <a class="text-link mt-4 ml-4" href="mailto:support@tareshwartutorials.com?subject=Missing%20PDF%20for%20note%20{{ $note->id }}">Report missing PDF</a>
        @else
            <h1>Page unavailable</h1>
            <p class="mt-4">Find your chapter in the notes library.</p>
            <x-search-form/>
        @endisset
    </div>
@endsection
