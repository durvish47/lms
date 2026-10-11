<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="page-title">Create Chapter</h2>
            <p class="page-subtitle">Add a new chapter under an existing topic.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('chapters.store') }}" class="page-card space-y-5">
                @csrf

                <div class="grid gap-5 md:grid-cols-2">
                    <div class="space-y-2 md:col-span-2">
                        <label for="topic-search">Search Topic</label>
                        <input id="topic-search" type="search" placeholder="Type to filter topics">
                        <label for="topic_id" class="sr-only">Topic</label>
                        <select id="topic_id" name="topic_id" required>
                            @foreach($topics as $topic)
                                <option value="{{ $topic->id }}" data-topic-title="{{ strtolower($topic->title) }}" @selected(old('topic_id', $selectedTopicId) == $topic->id)>{{ $topic->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label for="title">Title</label>
                        <input id="title" type="text" name="title" value="{{ old('title') }}" required>
                    </div>

                    <div class="space-y-2">
                        <label for="sort_order">Chapter Order</label>
                        <select id="sort_order" name="sort_order">
                            @foreach($positionOptions as $position)
                                <option value="{{ $position }}" @selected((int) old('sort_order', $positionOptions[0] ?? 1) === $position)>
                                    Position {{ $position }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="5">{{ old('description') }}</textarea>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-lg font-semibold text-slate-900">Current Topic Chapters</h3>
                        <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $topicChapters->count() }} existing</span>
                    </div>

                    <div class="mt-4 space-y-3">
                        @forelse($topicChapters as $item)
                            <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-white px-4 py-3">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">{{ $item->title }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($item->description, 80) ?: 'No description provided.' }}</p>
                                </div>
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">#{{ $item->sort_order }}</span>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">This topic does not have chapters yet.</p>
                        @endforelse
                    </div>
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ route('chapters.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Save Chapter</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (() => {
            const search = document.getElementById('topic-search');
            const select = document.getElementById('topic_id');

            if (!search || !select) {
                return;
            }

            const options = Array.from(select.options);
            const selected = select.selectedOptions[0];

            if (selected) {
                search.value = selected.textContent.trim();
            }

            search.addEventListener('input', () => {
                const term = search.value.trim().toLowerCase();

                options.forEach((option) => {
                    if (!option.value) {
                        return;
                    }

                    option.hidden = term !== '' && !option.dataset.topicTitle.includes(term);
                });
            });

            select.addEventListener('change', () => {
                const current = select.selectedOptions[0];

                if (current) {
                    search.value = current.textContent.trim();
                    search.dispatchEvent(new Event('input'));
                }
            });
        })();
    </script>
</x-app-layout>
