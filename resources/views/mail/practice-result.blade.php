<x-mail::message>
# Your Class 12 practice result

Hello {{ $studentName }},

You scored **{{ $score }} of {{ $total }}** on **{{ $testTitle }}** in Class 12 {{ $practiceSubject }}.

<x-mail::button :url="route('practice.index')">
Browse more practice tests
</x-mail::button>

Tareshwar Tutorials
</x-mail::message>
