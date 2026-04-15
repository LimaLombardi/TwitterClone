@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full rounded-xl bg-[#172029] px-4 py-2 text-start text-base font-semibold text-[#1d9bf0] focus:outline-none transition duration-150 ease-in-out'
            : 'block w-full rounded-xl px-4 py-2 text-start text-base font-semibold text-[#8b98a5] hover:bg-[#172029] hover:text-[#e7e9ea] focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
