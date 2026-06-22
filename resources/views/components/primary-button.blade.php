<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-[#F9A505] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#d48d04] focus:bg-[#d48d04] active:bg-[#b07803] focus:outline-none focus:ring-2 focus:ring-[#F9A505] focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
