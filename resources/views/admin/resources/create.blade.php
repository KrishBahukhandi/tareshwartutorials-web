@extends('layouts.admin')
@section('title', 'Upload note')
@section('content')
    <section class="form-page">
        <a class="text-link mb-4" href="{{ route('admin.resources.index') }}">Back to notes</a>
        <h1>Upload note</h1>
        <x-admin-alerts/>
        <form method="POST" action="{{ route('admin.resources.store') }}" enctype="multipart/form-data" class="grid gap-5">
            @csrf
            <label>Title<input type="text" name="title" value="{{ old('title') }}" maxlength="255" required></label>
            <div class="grid gap-4 sm:grid-cols-2">
                <label>Class
                    <select data-note-class="{{ json_encode($taxonomy) }}" name="class_level" required>
                        @foreach(array_keys($taxonomy) as $level)
                            <option value="{{ $level }}" @selected(old('class_level') == $level)>Class {{ $level }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Subject
                    <select name="subject" id="subject" data-selected="{{ old('subject') }}" required>
                        <option value="">Select subject</option>
                        @foreach(collect($taxonomy)->flatten()->unique() as $subject)
                            <option @selected(old('subject') === $subject)>{{ $subject }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Chapter<input type="text" name="chapter" value="{{ old('chapter') }}" maxlength="200" placeholder="Chapter 1"></label>
                <label>Board<input type="text" name="board" value="{{ old('board', 'NCERT') }}" maxlength="50"></label>
            </div>
            <label>Summary or revision notes<textarea name="description" rows="6" maxlength="20000">{{ old('description') }}</textarea></label>
            <label>PDF, up to 20 MB<input type="file" name="file" accept="application/pdf" required></label>
            <input type="hidden" name="is_published" value="0">
            <label><input type="checkbox" name="is_published" value="1" @checked(old('is_published', true))> Publish immediately</label>
            <button class="button">Upload note</button>
        </form>
    </section>
@endsection
