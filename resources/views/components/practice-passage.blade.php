@props(['passage' => null, 'language' => 'en', 'expanded' => false])

@if($passage)
    <details {{ $attributes->class(['mb-3 rounded-lg border border-(--line) bg-(--bg) px-3 py-2']) }} lang="{{ $language }}" @if($expanded) open @endif>
        <summary class="cursor-pointer font-semibold">{{ $language === 'hi' ? 'अपठित पाठ' : 'Reading passage' }}</summary>
        <p class="mt-2 whitespace-pre-line">{{ $passage }}</p>
    </details>
@endif
