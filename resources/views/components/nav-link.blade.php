@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center rounded-t-xl border-b-2 border-indigo-400 px-1 pt-1 text-sm font-medium leading-5 text-gray-900 transition-all duration-200 ease-out dark:border-indigo-600 dark:text-gray-100'
            : 'inline-flex items-center rounded-t-xl border-b-2 border-transparent px-1 pt-1 text-sm font-medium leading-5 text-gray-500 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400 dark:hover:border-gray-700 dark:hover:text-gray-300';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
