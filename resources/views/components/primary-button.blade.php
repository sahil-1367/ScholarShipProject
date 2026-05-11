<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex justify-center items-center px-6 py-3 bg-slate-900 border border-transparent rounded-lg font-bold text-sm text-white uppercase tracking-wider hover:bg-emerald-600 focus:bg-emerald-600 active:bg-emerald-700 focus:outline-none focus:ring-0 ring-0 active:scale-95 transition-colors duration-150 shadow-md hover:shadow-lg active:shadow-none']) }}>
    {{ $slot }}
</button>
