<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 rounded-2xl bg-gradient-to-r from-blue-500 to-sky-400 text-white text-xs font-semibold uppercase tracking-widest shadow-sm shadow-brand-soft hover:brightness-105 active:brightness-95 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
 {{ $slot }}
</button>
