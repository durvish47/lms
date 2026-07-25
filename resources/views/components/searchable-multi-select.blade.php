@props([
    'name',
    'label',
    'options' => [],
    'selected' => [],
    'placeholder' => 'Select items',
    'changeEvent' => null,
])

@php
    $selectedValues = collect($selected)->map(fn ($value) => (string) $value)->all();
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
                    data_get($option, 'searchable'),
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
        selected: @js($selectedValues),
        options: @js($options),
        changeEvent: @js($changeEvent),
        toggle(value) {
            const stringValue = String(value);
            this.selected = this.selected.includes(stringValue)
                ? this.selected.filter((item) => item !== stringValue)
                : [...this.selected, stringValue];
            this.emitChange();
        },
        openPicker() {
            this.open = true;
            this.$nextTick(() => this.$refs.searchInput?.focus());
        },
        closePicker() {
            this.open = false;
            this.search = '';
        },
        clearAll() {
            this.selected = [];
            this.emitChange();
        },
        emitChange() {
            if (!this.changeEvent) {
                return;
            }

            window.dispatchEvent(new CustomEvent(this.changeEvent, {
                detail: {
                    selected: [...this.selected],
                },
            }));
        },
        filteredOptions() {
            const term = this.search.trim().toLowerCase();
            return this.options.filter((option) => term === '' || option.searchable.includes(term));
        },
        selectedLabelText() {
            if (!this.selected.length) {
                return @js($placeholder);
            }

            const selectedLabels = this.options
                .filter((option) => this.selected.includes(option.value))
                .map((option) => option.label);

            return selectedLabels.length > 2
                ? `${selectedLabels.slice(0, 2).join(', ')} +${selectedLabels.length - 2}`
                : selectedLabels.join(', ');
        },
    }"
    x-on:keydown.escape.window="closePicker()"
    class="space-y-2"
>
    <label class="text-sm font-medium text-slate-700">{{ $label }}</label>

    <button
        type="button"
        class="flex w-full items-center justify-between rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-left text-sm text-slate-700 shadow-sm transition hover:bg-slate-50"
        x-on:click="openPicker()"
    >
        <span class="truncate" x-text="selectedLabelText()"></span>
        <span class="ml-4 inline-flex rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-600" x-text="selected.length"></span>
    </button>

    <template x-for="value in selected" :key="value">
        <input type="hidden" name="{{ $name }}[]" :value="value">
    </template>

    <template x-teleport="body">
        <div
            x-cloak
            x-show="open"
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center px-4 py-6"
        >
            <div class="absolute inset-0 bg-slate-950/50" x-on:click="closePicker()"></div>

            <div class="relative w-full max-w-2xl overflow-hidden rounded-3xl bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">{{ $label }}</h3>
                        <p class="text-sm text-slate-500">Search and pick one or more items.</p>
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

                <div class="max-h-[60vh] overflow-y-auto p-4">
                    <template x-if="filteredOptions().length">
                        <div class="grid gap-2">
                            <template x-for="option in filteredOptions()" :key="option.value">
                                <label class="flex cursor-pointer items-center justify-between gap-4 rounded-2xl border border-slate-200 px-4 py-3 transition hover:bg-slate-50">
                                    <div class="min-w-0">
                                        <span class="block text-sm font-medium text-slate-800" x-text="option.label"></span>
                                        <div class="mt-2 flex flex-wrap gap-2" x-show="option.meta.length">
                                            <template x-for="metaItem in option.meta" :key="metaItem">
                                                <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600" x-text="metaItem"></span>
                                            </template>
                                        </div>
                                    </div>
                                    <input
                                        type="checkbox"
                                        name="{{ $name }}[]"
                                        :value="option.value"
                                        class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                        :checked="selected.includes(option.value)"
                                        x-on:change="toggle(option.value)"
                                    >
                                </label>
                            </template>
                        </div>
                    </template>

                    <div x-cloak x-show="filteredOptions().length === 0" class="rounded-2xl border border-dashed border-slate-200 px-4 py-10 text-center text-sm text-slate-500">
                        No matching items found.
                    </div>
                </div>

                <div class="flex items-center justify-between gap-3 border-t border-slate-200 px-5 py-4">
                    <button type="button" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50" x-on:click="clearAll()">
                        Clear All
                    </button>

                    <div class="flex items-center gap-2">
                        <button type="button" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50" x-on:click="closePicker()">
                            Cancel
                        </button>
                        <button type="button" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500" x-on:click="closePicker()">
                            Apply
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>
