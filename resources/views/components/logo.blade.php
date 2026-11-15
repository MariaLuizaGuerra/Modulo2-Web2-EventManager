@props(['light' => false])
@php $id = 'lg' . \Illuminate\Support\Str::random(6); @endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2']) }}>
    <svg viewBox="0 0 40 40" class="w-9 h-9" aria-hidden="true">
        <defs>
            <linearGradient id="{{ $id }}" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#4f46e5" />
                <stop offset="1" stop-color="#9333ea" />
            </linearGradient>
        </defs>
        <rect width="40" height="40" rx="10" fill="url(#{{ $id }})" />
        <rect x="9" y="12" width="22" height="19" rx="3" fill="#ffffff" />
        <rect x="9" y="12" width="22" height="6" rx="3" fill="#c7d2fe" />
        <rect x="14" y="8" width="3" height="7" rx="1.5" fill="#ffffff" />
        <rect x="23" y="8" width="3" height="7" rx="1.5" fill="#ffffff" />
        <path d="M15 24.5l3.5 3.5 6.5-7" fill="none" stroke="#4f46e5" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
    </svg>
    <span class="text-xl font-extrabold tracking-tight {{ $light ? 'text-white' : 'text-gray-900' }}">Event<span class="{{ $light ? 'text-indigo-200' : 'text-indigo-600' }}">Manager</span></span>
</span>