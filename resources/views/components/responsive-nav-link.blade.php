@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-xl border-l-4 border-indigo-400 bg-indigo-50 px-3 pe-4 py-2 text-start text-base font-medium text-indigo-700 transition-all duration-200 ease-out dark:border-indigo-600 dark:bg-indigo-900/50 dark:text-indigo-300'
            : 'block w-full rounded-xl border-l-4 border-transparent px-3 pe-4 py-2 text-start text-base font-medium text-gray-600 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:border-gray-300 hover:bg-gray-50 hover:text-gray-800 dark:text-gray-400 dark:hover:border-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
