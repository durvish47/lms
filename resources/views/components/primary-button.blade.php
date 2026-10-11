<button
    x-data="{ loading: false }"
    x-on:click="if ($el.form && !$el.form.reportValidity()) return; loading = true"
    x-bind:aria-busy="loading.toString()"
    {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 ease-out hover:-translate-y-0.5 hover:bg-indigo-500 hover:shadow-md active:translate-y-0 active:scale-[0.99] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500/20 disabled:cursor-not-allowed disabled:opacity-60 disabled:hover:translate-y-0']) }}>
    <x-icon name="spinner" class="h-4 w-4 animate-spin" x-show="loading" x-cloak />
    <span x-bind:class="loading ? 'opacity-70' : ''">
        {{ $slot }}
    </span>
</button>
