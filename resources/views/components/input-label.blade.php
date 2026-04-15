@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-semibold text-[#14171a]']) }}>
    {{ $value ?? $slot }}
</label>
