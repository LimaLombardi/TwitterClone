<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center rounded-full border border-transparent bg-[#e0245e] px-5 py-2 font-semibold text-sm text-white transition duration-150 hover:bg-[#c81e52] focus:outline-none focus:ring-2 focus:ring-[#e0245e] focus:ring-offset-2 active:bg-[#a81845]']) }}>
    {{ $slot }}
</button>
