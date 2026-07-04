@props(['active'])

@php
$classes = ($active ?? false)
            ? 'group flex items-center px-3 py-2 text-sm font-medium rounded-md w-full bg-gray-800 text-white border-l-4 border-indigo-500 transition duration-150 ease-in-out'
            : 'group flex items-center px-3 py-2 text-sm font-medium rounded-md w-full text-gray-300 hover:bg-gray-800 hover:text-white border-l-4 border-transparent transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
