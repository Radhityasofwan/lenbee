<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2 bg-white/90 border border-brand-200/70 rounded-2xl font-semibold text-xs text-brand-700 uppercase tracking-widest shadow-sm hover:bg-brand-50/80 focus:outline-none focus:ring-2 focus:ring-brand-300 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150']) }}>
 {{ $slot }}
</button>
