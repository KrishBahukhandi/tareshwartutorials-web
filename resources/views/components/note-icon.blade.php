@props(['subject'])
@php
    $symbol = match ($subject) {
        'Mathematics' => 'math',
        'Science', 'Biology', 'Chemistry', 'Physics' => 'science',
        'History', 'Political Science' => 'history',
        'Geography' => 'globe',
        'Economics', 'Accountancy', 'Business Studies' => 'chart',
        default => 'book',
    };
@endphp
<span class="subject-icon symbol-{{ $symbol }}"><x-icon :name="$symbol"/></span>
