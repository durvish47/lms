@props([
    'name',
    'label',
    'options' => [],
    'selected' => null,
    'placeholder' => 'Select item',
    'changeEvent' => null,
    'optionsEvent' => null,
])

@php
    $selectedValue = filled($selected) ? (string) $selected : '';
    $options = collect($options)->map(function ($option) {
        $meta = collect(data_get($option, 'meta', []))
            ->filter(fn ($value) => filled($value))
            ->map(fn ($value) => (string) $value)
            ->values()
            ->all();

        return [
            'value' => (string) data_get($option, 'value'),
            'label' => (string) data_get($option, 'label'),
            'meta' => $meta,
            'searchable' => mb_strtolower(
                collect([
                    data_get($option, 'label'),
                    ...$meta,
                ])->filter()->implode(' ')
            ),
        ];
    })->values();
@endphp

<div
    x-data="{
        open: false,
        search: '',
        selected: @js($selectedValue),
        options: @js($options),
        bodyOverflow: '',
        bodyPaddingRight: '',
        changeEvent: @js($changeEvent),
        optionsEvent: @js($optionsEvent),
        optionsListener: null,
        init() {
            if (!this.optionsEvent) {
                return;
            }

            this.optionsListener = (event) => {
                const options = Array.isArray(event?.detail?.options) ? event.detail.options : [];
                const selected = event?.detail?.selected;

                this.options = options;

                if (selected !== undefined) {
                    const nextSelected = String(selected || '');
                    this.selected = nextSelected && this.options.some((option) => option.value === nextSelected)
                        ? nextSelected
                        : '';
                } else if (!this.options.some((option) => option.value === this.selected)) {
                    this.selected = '';
                }
            };

            window.addEventListener(this.optionsEvent, this.optionsListener);
        },
        openPicker() {
            this.bodyOverflow = document.body.style.overflow;
            this.bodyPaddingRight = document.body.style.paddingRight;

            const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;

            document.body.style.overflow = 'hidden';
            if (scrollbarWidth > 0) {
                document.body.style.paddingRight = `${scrollbarWidth}px`;
            }

            this.open = true;
            this.$nextTick(() => this.$refs.searchInput?.focus());
        },
        closePicker() {
            this.open = false;
            this.search = '';
            document.body.style.overflow = this.bodyOverflow;
            document.body.style.paddingRight = this.bodyPaddingRight;
        },
        choose(option) {
            this.selected = option.value;
            this.emitChange(option);
            this.closePicker();
        },
        clearSelected() {
            this.selected = '';
            this.emitChange(null);
        },
        emitChange(option) {
            if (!this.changeEvent) {
                return;
            }

            window.dispatchEvent(new CustomEvent(this.changeEvent, {
                detail: {
                    value: option?.value ?? '',
                    option: option ?? null,
                },
            }));
        },
        filteredOptions() {
            const term = this.search.trim().toLowerCase();

            return this.options.filter((option) => term === '' || option.searchable.includes(term));
        },
        selectedOption() {
            return this.options.find((option) => option.value === this.selected) ?? null;
        },
        selectedLabelText() {
            const option = this.selectedOption();

            return option ? option.label : @js($placeholder);
        },
    }"
    x-on:keydown.escape.window="closePicker()"
    class="space-y-2"
>
    <label class="text-sm font-medium text-slate-700">{{ $label }}</label>

    <input type="hidden" name="{{ $name }}" :value="selected">

    <button
        type="button"
        class="flex w-full items-center justify-between rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-left text-sm text-slate-700 shadow-sm transition hover:bg-slate-50"
        x-on:click="openPicker()"
    >
        <span class="truncate" x-text="selectedLabelText()"></span>
        <span class="ml-4 inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-600" x-show="selected" x-cloak>
            Selected
        </span>
    </button>

    <template x-teleport="body">
        <div
            x-cloak
            x-show="open"
            x-transition.opacity
            class="fixed inset-0 z-50 px-4 py-6 sm:px-6 sm:py-8"
        >
            <div class="absolute inset-0 bg-slate-950/50" x-on:click="closePicker()"></div>

            <div class="relative mx-auto flex max-h-[calc(100vh-3rem)] w-full max-w-3xl flex-col overflow-hidden rounded-3xl bg-white shadow-2xl sm:mt-8 sm:mb-8">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">{{ $label }}</h3>
                        <p class="text-sm text-slate-500">Search by chapter, topic, creator, or tenant details.</p>
                    </div>

                    <button type="button" class="rounded-full p-2 text-slate-500 transition hover:bg-slate-100 hover:text-slate-700" x-on:click="closePicker()">
                        <span class="sr-only">Close</span>
                        &times;
                    </button>
                </div>

                <div class="border-b border-slate-200 p-4">
                    <input
                        x-ref="searchInput"
                        type="search"
                        x-model="search"
                        placeholder="Search {{ strtolower($label) }}"
                        class="w-full rounded-xl border-slate-300"
                    >
                </div>

                <div class="min-h-0 flex-1 overflow-y-auto p-4">
                    <template x-if="filteredOptions().length">
                        <div class="grid gap-2">
                            <template x-for="option in filteredOptions()" :key="option.value">
                                <button
                                    type="button"
                                    class="w-full rounded-2xl border px-4 py-3 text-left transition"
                                    :class="selected === option.value ? 'border-indigo-300 bg-indigo-50 ring-1 ring-indigo-200' : 'border-slate-200 bg-white hover:bg-slate-50'"
                                    x-on:click="choose(option)"
                                >
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-semibold text-slate-900" x-text="option.label"></p>
                                            <div class="mt-2 flex flex-wrap gap-2">
                                                <template x-for="metaItem in option.meta" :key="metaItem">
                                                    <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600" x-text="metaItem"></span>
                                                </template>
                                            </div>
                                        </div>

                                        <span
                                            class="inline-flex shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold"
                                            :class="selected === option.value ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600'"
                                            x-show="selected === option.value"
                                        >
                                            Selected
                                        </span>
                                    </div>
                                </button>
                            </template>
                        </div>
                    </template>

                    <div x-cloak x-show="filteredOptions().length === 0" class="rounded-2xl border border-dashed border-slate-200 px-4 py-10 text-center text-sm text-slate-500">
                        No matching items found.
                    </div>
                </div>

                <div class="flex items-center justify-between gap-3 border-t border-slate-200 px-5 py-4">
                    <button type="button" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50" x-on:click="clearSelected()">
                        Clear
                    </button>

                    <button type="button" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500" x-on:click="closePicker()">
                        Done
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>
