@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center rounded-full px-4 py-2 text-sm font-semibold leading-5 text-[#1d9bf0] bg-[#172029] focus:outline-none transition duration-150 ease-in-out'
            : 'inline-flex items-center rounded-full px-4 py-2 text-sm font-semibold leading-5 text-[#8b98a5] hover:bg-[#172029] hover:text-[#e7e9ea] focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
