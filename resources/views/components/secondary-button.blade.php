<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center rounded-full border border-[#ccd6dd] bg-white px-5 py-2 font-semibold text-sm text-[#14171a] transition duration-150 hover:bg-[#f5f8fa] focus:outline-none focus:ring-2 focus:ring-[#1da1f2] focus:ring-offset-2 disabled:opacity-25']) }}>
    {{ $slot }}
</button>
