<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center rounded-full border border-transparent bg-[#1da1f2] px-5 py-2 font-semibold text-sm text-white transition duration-150 hover:bg-[#0c85d0] focus:bg-[#0c85d0] focus:outline-none focus:ring-2 focus:ring-[#1da1f2] focus:ring-offset-2 active:bg-[#0a6fae]']) }}>
    {{ $slot }}
</button>
