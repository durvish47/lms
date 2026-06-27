@props([
    'name' => 'spark',
    'class' => 'h-5 w-5',
])

@php
    $svgClasses = trim($class . ' shrink-0');
@endphp

@switch($name)
    @case('spinner')
        <svg {{ $attributes->merge(['class' => $svgClasses, 'fill' => 'none', 'viewBox' => '0 0 24 24', 'aria-hidden' => 'true']) }}>
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"></path>
        </svg>
        @break
    @case('assignment')
        <svg {{ $attributes->merge(['class' => $svgClasses, 'fill' => 'none', 'viewBox' => '0 0 24 24', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true']) }}>
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 4.5V4a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v.5m-4 0h-4A2.5 2.5 0 0 0 5.5 7v11A2.5 2.5 0 0 0 8 20.5h8a2.5 2.5 0 0 0 2.5-2.5V7A2.5 2.5 0 0 0 16 4.5h-4m-4 0h4"></path>
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 11h8M8 15h5"></path>
        </svg>
        @break
    @case('topic')
        <svg {{ $attributes->merge(['class' => $svgClasses, 'fill' => 'none', 'viewBox' => '0 0 24 24', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true']) }}>
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75 5.5 8.1v7.8L12 20.25l6.5-4.35V8.1L12 3.75Z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v12"></path>
        </svg>
        @break
    @case('chapter')
        <svg {{ $attributes->merge(['class' => $svgClasses, 'fill' => 'none', 'viewBox' => '0 0 24 24', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true']) }}>
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 6.75A2.25 2.25 0 0 1 6.75 4.5H19.5v15H6.75A2.25 2.25 0 0 1 4.5 17.25V6.75Z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 7.5h7.5M9 11h7.5M9 14.5h5"></path>
        </svg>
        @break
    @case('module')
        <svg {{ $attributes->merge(['class' => $svgClasses, 'fill' => 'none', 'viewBox' => '0 0 24 24', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true']) }}>
            <path stroke-linecap="round" stroke-linejoin="round" d="m12 3 8.5 5v8L12 21l-8.5-5V8L12 3Z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" d="m12 8 5 2.9v5.8l-5 2.9-5-2.9V10.9L12 8Z"></path>
        </svg>
        @break
    @case('quiz')
        <svg {{ $attributes->merge(['class' => $svgClasses, 'fill' => 'none', 'viewBox' => '0 0 24 24', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true']) }}>
            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 7.5A4.5 4.5 0 0 1 12 3h2.5A4.5 4.5 0 0 1 19 7.5v9A4.5 4.5 0 0 1 14.5 21H9.5A4.5 4.5 0 0 1 5 16.5v-9A4.5 4.5 0 0 1 7.5 7.5Z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 9h4M10 12h4M10 15h2.5"></path>
        </svg>
        @break
    @case('organization')
        <svg {{ $attributes->merge(['class' => $svgClasses, 'fill' => 'none', 'viewBox' => '0 0 24 24', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true']) }}>
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20.25h15M6.75 20.25V6.75A2.25 2.25 0 0 1 9 4.5h6A2.25 2.25 0 0 1 17.25 6.75v13.5"></path>
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 8.25h1.5m3 0H15M9 11.25h1.5m3 0H15M9 14.25h1.5m3 0H15"></path>
        </svg>
        @break
    @case('learning')
        <svg {{ $attributes->merge(['class' => $svgClasses, 'fill' => 'none', 'viewBox' => '0 0 24 24', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true']) }}>
            <path stroke-linecap="round" stroke-linejoin="round" d="m12 4-8 4 8 4 8-4-8-4Z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 12l8 4 8-4"></path>
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l8 4 8-4"></path>
        </svg>
        @break
    @case('certificate')
        <svg {{ $attributes->merge(['class' => $svgClasses, 'fill' => 'none', 'viewBox' => '0 0 24 24', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true']) }}>
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 4.5h10.5a2.25 2.25 0 0 1 2.25 2.25v7.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 14.25v-7.5A2.25 2.25 0 0 1 6.75 4.5Z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 8.25h7.5M8.25 11.25h4.5"></path>
            <path stroke-linecap="round" stroke-linejoin="round" d="m12 14.25 1.5 1.5 2.25-.75-.75 2.25 1.5 1.5-2.25.75-.75 2.25-1.5-1.5-1.5 1.5-.75-2.25-2.25-.75 1.5-1.5-.75-2.25 2.25.75L12 14.25Z"></path>
        </svg>
        @break
    @case('users')
        <svg {{ $attributes->merge(['class' => $svgClasses, 'fill' => 'none', 'viewBox' => '0 0 24 24', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true']) }}>
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 7.5a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20.25a7.5 7.5 0 0 1 15 0"></path>
        </svg>
        @break
    @case('target')
        <svg {{ $attributes->merge(['class' => $svgClasses, 'fill' => 'none', 'viewBox' => '0 0 24 24', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true']) }}>
            <circle cx="12" cy="12" r="8.25"></circle>
            <circle cx="12" cy="12" r="4.25"></circle>
            <circle cx="12" cy="12" r="1.25" fill="currentColor" stroke="none"></circle>
        </svg>
        @break
    @case('check')
        <svg {{ $attributes->merge(['class' => $svgClasses, 'fill' => 'none', 'viewBox' => '0 0 24 24', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true']) }}>
            <path stroke-linecap="round" stroke-linejoin="round" d="m5.25 12.75 4.5 4.5 9-10.5"></path>
        </svg>
        @break
    @case('clock')
        <svg {{ $attributes->merge(['class' => $svgClasses, 'fill' => 'none', 'viewBox' => '0 0 24 24', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true']) }}>
            <circle cx="12" cy="12" r="8.25"></circle>
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5v5l3 1.8"></path>
        </svg>
        @break
    @case('trophy')
        <svg {{ $attributes->merge(['class' => $svgClasses, 'fill' => 'none', 'viewBox' => '0 0 24 24', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true']) }}>
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5h7.5v2.25a3.75 3.75 0 0 1-7.5 0V4.5Z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6.75H4.5A2.25 2.25 0 0 0 6.75 9h.75"></path>
            <path stroke-linecap="round" stroke-linejoin="round" d="M18 6.75h1.5A2.25 2.25 0 0 1 17.25 9h-.75"></path>
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 12v2.25M9.75 19.5h4.5"></path>
        </svg>
        @break
    @case('warning')
        <svg {{ $attributes->merge(['class' => $svgClasses, 'fill' => 'none', 'viewBox' => '0 0 24 24', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true']) }}>
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.29 3.86 1.82 18a1.5 1.5 0 0 0 1.28 2.25h17.8A1.5 1.5 0 0 0 22.18 18L13.71 3.86a1.5 1.5 0 0 0-2.42 0Z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4.5"></path>
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5h.01"></path>
        </svg>
        @break
    @case('error')
        <svg {{ $attributes->merge(['class' => $svgClasses, 'fill' => 'none', 'viewBox' => '0 0 24 24', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true']) }}>
            <circle cx="12" cy="12" r="8.25"></circle>
            <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5M14.25 9.75l-4.5 4.5"></path>
        </svg>
        @break
    @default
        <svg {{ $attributes->merge(['class' => $svgClasses, 'fill' => 'none', 'viewBox' => '0 0 24 24', 'stroke' => 'currentColor', 'stroke-width' => '1.8', 'aria-hidden' => 'true']) }}>
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5 19.5 12 12 19.5 4.5 12 12 4.5Z"></path>
        </svg>
@endswitch
