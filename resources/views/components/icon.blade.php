@props(['name'])
<svg {{ $attributes->class('icon') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('search') <circle cx="10.7" cy="10.7" r="7.3"/><path d="m16 16 5 5"/> @break
        @case('arrow') <path d="M4 12h16m-7-7 7 7-7 7"/> @break
        @case('chevron') <path d="m9 5 7 7-7 7"/> @break
        @case('menu') <path d="M3 6h18M3 12h18M3 18h18"/> @break
        @case('close') <path d="M5 5l14 14M5 19 19 5"/> @break
        @case('moon') <path d="M20.8 14.1A9 9 0 0 1 9.9 3.2a9 9 0 1 0 10.9 10.9Z"/> @break
        @case('sun') <circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5"/> @break
        @case('book') <path d="M12 6C9 4 6 4 2 4v15c4 0 7 0 10 2 3-2 6-2 10-2V4c-4 0-7 0-10 2v15"/> @break
        @case('download') <path d="M12 3v12m-5-5 5 5 5-5M4 15v4a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-4"/> @break
        @case('math') <path d="M5 3h14v18H5zM9 7h6M9 11h.5m5 0h.5M9 14h.5m5 0h.5M9 17h.5m5 0h.5"/> @break
        @case('science') <path d="M8 3h8m-6 0v6L4 19a1.5 1.5 0 0 0 1.5 2h13a1.5 1.5 0 0 0 1.5-2L14 9V3M7.5 13h9"/> @break
        @case('history') <path d="M2 9h20L12 3 2 9Zm3 3v6m5-6v6m4-6v6m5-6v6M3 21h18"/> @break
        @case('globe') <circle cx="12" cy="12" r="9"/><ellipse cx="12" cy="12" rx="4" ry="9"/><path d="M3 12h18"/> @break
        @case('chart') <path d="M4 3v17h17M8 15v-4m5 4V6m5 9V9"/> @break
    @endswitch
</svg>
