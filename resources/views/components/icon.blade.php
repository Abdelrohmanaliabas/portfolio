@props([
    'name',
])

@php
    $base = [
        'xmlns' => 'http://www.w3.org/2000/svg',
        'viewBox' => '0 0 24 24',
        'fill' => 'currentColor',
        'aria-hidden' => 'true',
    ];
@endphp

@switch (strtolower((string) $name))
    @case('php')
    @case('laravel')
    @case('angular')
    @case('typescript')
    @case('javascript')
    @case('html')
    @case('html5')
    @case('css')
    @case('bootstrap')
    @case('tailwind')
    @case('tailwindcss')
    @case('mysql')
    @case('linux')
    @case('figma')
        @php
            $label = strtoupper(match (strtolower((string) $name)) {
                'typescript' => 'TS',
                'javascript' => 'JS',
                'tailwindcss' => 'TW',
                default => substr(strtoupper((string) $name), 0, 2),
            });
        @endphp
        <svg {{ $attributes->merge($base) }} viewBox="0 0 24 24">
            <rect x="3" y="3" width="18" height="18" rx="6" fill="currentColor" opacity="0.12" />
            <rect x="3" y="3" width="18" height="18" rx="6" fill="none" stroke="currentColor" opacity="0.35" />
            <text x="12" y="14" text-anchor="middle" font-size="8" font-weight="700" fill="currentColor" font-family="ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial">
                {{ $label }}
            </text>
        </svg>
    @break

    @case('github')
        <svg {{ $attributes->merge($base) }} viewBox="0 0 24 24">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M12 .5a11.5 11.5 0 0 0-3.64 22.4c.58.1.79-.25.79-.56v-2c-3.22.7-3.9-1.38-3.9-1.38-.53-1.34-1.29-1.7-1.29-1.7-1.05-.72.08-.7.08-.7 1.17.08 1.78 1.2 1.78 1.2 1.03 1.78 2.71 1.26 3.37.96.1-.75.4-1.26.73-1.55-2.57-.29-5.28-1.28-5.28-5.7 0-1.26.45-2.3 1.2-3.12-.12-.29-.52-1.47.12-3.07 0 0 .97-.31 3.18 1.2a10.9 10.9 0 0 1 5.8 0c2.2-1.51 3.17-1.2 3.17-1.2.64 1.6.25 2.78.12 3.07.75.82 1.2 1.86 1.2 3.12 0 4.43-2.71 5.4-5.3 5.69.42.36.79 1.08.79 2.18v3.24c0 .31.2.67.8.56A11.5 11.5 0 0 0 12 .5Z"/>
        </svg>
    @break

    @case('linkedin')
        <svg {{ $attributes->merge($base) }} viewBox="0 0 24 24">
            <path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9h4v12H3V9Zm6 0h3.8v1.7h.1c.53-1 1.82-2.06 3.75-2.06 4.01 0 4.75 2.64 4.75 6.08V21h-4v-5.36c0-1.28-.02-2.93-1.79-2.93-1.79 0-2.06 1.4-2.06 2.84V21H9V9Z"/>
        </svg>
    @break

    @case('phone')
        <svg {{ $attributes->merge($base) }}>
            <path d="M6.6 10.8c1.4 2.6 3.5 4.7 6.1 6.1l2-2a1 1 0 0 1 1-.25c1.1.36 2.3.55 3.5.55a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.2 21 3 13.8 3 4a1 1 0 0 1 1-1h3.7a1 1 0 0 1 1 1c0 1.2.2 2.4.55 3.5a1 1 0 0 1-.25 1l-2 2Z"/>
        </svg>
    @break

    @case('whatsapp')
        <svg {{ $attributes->merge($base) }} viewBox="0 0 24 24">
            <path d="M12 2a9.9 9.9 0 0 0-8.55 14.9L2.3 22l5.3-1.4A10 10 0 1 0 12 2Zm0 18.1c-1.5 0-3-.4-4.3-1.1l-.3-.2-3.1.9.9-3-.2-.3A8.2 8.2 0 1 1 12 20.1Zm4.7-5.6c-.3-.1-1.6-.8-1.8-.9s-.4-.1-.6.1-.7.9-.9 1.1-.3.2-.6.1a6.7 6.7 0 0 1-2-1.3 7.4 7.4 0 0 1-1.4-1.7c-.1-.2 0-.4.1-.5l.4-.5c.1-.1.2-.3.3-.4.1-.1.1-.3 0-.4s-.6-1.5-.8-2-.4-.4-.6-.4h-.5c-.2 0-.4.1-.6.3s-.8.8-.8 2 .8 2.3 1 2.5c.1.2 1.6 2.5 3.9 3.5.5.2.9.4 1.2.5.5.2.9.2 1.2.1.4-.1 1.6-.7 1.8-1.4.2-.7.2-1.2.1-1.4s-.2-.1-.4-.2Z"/>
        </svg>
    @break

    @case('location')
        <svg {{ $attributes->merge($base) }}>
            <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2a7 7 0 0 0-7 7c0 5.25 7 13 7 13s7-7.75 7-13a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5Z"/>
        </svg>
    @break

    @case('link')
        <svg {{ $attributes->merge($base) }}>
            <path d="M10 13a5 5 0 0 1 0-7l1.4-1.4a5 5 0 0 1 7 7L17 12.9a1 1 0 1 1-1.4-1.4l1.4-1.4a3 3 0 1 0-4.2-4.2L11.4 7.3a3 3 0 0 0 0 4.2 1 1 0 0 1-1.4 1.4Z"/>
            <path d="M14 11a5 5 0 0 1 0 7L12.6 19.4a5 5 0 0 1-7-7L7 11.1a1 1 0 0 1 1.4 1.4L7 13.9a3 3 0 1 0 4.2 4.2l1.4-1.4a3 3 0 0 0 0-4.2A1 1 0 1 1 14 11Z"/>
        </svg>
    @break

    @case('code')
        <svg {{ $attributes->merge($base) }}>
            <path d="M9.4 16.6a1 1 0 0 1-1.4 0L3.4 12l4.6-4.6a1 1 0 1 1 1.4 1.4L6.2 12l3.2 3.2a1 1 0 0 1 0 1.4Zm5.2 0a1 1 0 0 0 1.4 0L20.6 12l-4.6-4.6a1 1 0 1 0-1.4 1.4l3.2 3.2-3.2 3.2a1 1 0 0 0 0 1.4Z"/>
        </svg>
    @break

    @case('database')
        <svg {{ $attributes->merge($base) }}>
            <path d="M12 2c-4.4 0-8 1.8-8 4v12c0 2.2 3.6 4 8 4s8-1.8 8-4V6c0-2.2-3.6-4-8-4Zm0 2c3.7 0 6 .9 6 2s-2.3 2-6 2-6-.9-6-2 2.3-2 6-2Zm0 16c-3.7 0-6-.9-6-2v-2c1.5 1.1 4.1 1.7 6 1.7s4.5-.6 6-1.7v2c0 1.1-2.3 2-6 2Zm0-5.3c-3.7 0-6-.9-6-2v-2c1.5 1.1 4.1 1.7 6 1.7s4.5-.6 6-1.7v2c0 1.1-2.3 2-6 2Zm0-5.3c-3.7 0-6-.9-6-2V7c1.5 1.1 4.1 1.7 6 1.7S16.5 8.1 18 7v.4c0 1.1-2.3 2-6 2Z"/>
        </svg>
    @break

    @default
        <svg {{ $attributes->merge($base) }}>
            <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm1 5a1 1 0 1 0-2 0v5.2l-2.6 2.6a1 1 0 1 0 1.4 1.4l2.9-2.9c.2-.2.3-.4.3-.7V7Z"/>
        </svg>
@endswitch
