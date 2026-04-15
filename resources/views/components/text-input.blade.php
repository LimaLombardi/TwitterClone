@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-2xl border-[#ccd6dd] bg-white px-4 py-2 shadow-sm focus:border-[#1da1f2] focus:ring-[#1da1f2]']) }}>
