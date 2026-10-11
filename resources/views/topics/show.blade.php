<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">{{ $topic->title }}</h2>
                <p class="mt-1 text-sm text-slate-500">Topic details, publication controls, and related content.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                @php($canManageTopic = auth()->user()->isSuperAdmin() || $topic->organization_id === auth()->user()->organization_id)
                @if($canManageTopic)
                    <a href="{{ route('topics.edit', $topic) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Edit</a>
                @endif
                <a href="{{ route('topics.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <dl class="grid gap-6 md:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Organization</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $topic->organization?->name ?? 'Global' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Created By</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $topic->creator?->name ?? 'System' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Status</dt>
                        <dd class="mt-1">
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $topic->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $topic->is_published ? 'Published' : 'Draft' }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Self Enrollment</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $topic->allow_self_enrollment ? 'Enabled' : 'Disabled' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Final Assessment</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">
                            {{ $topic->finalAssessmentQuiz?->title ?? 'Not assigned' }}
                        </dd>
                    </div>
                </dl>

                <p class="mt-6 text-sm leading-6 text-slate-600">{{ $topic->description ?: 'No description available.' }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap gap-3">
                    @if($canManageTopic)
                        @php($publishBlockingReasons = $topic->publishBlockingReasons())
                        @if($topic->is_published || $publishBlockingReasons->isEmpty())
                            <form method="POST" action="{{ route('topics.publish', $topic) }}" onsubmit="return confirm('Change this topic publication status?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center justify-center rounded-xl {{ $topic->is_published ? 'border border-amber-300 bg-amber-50 text-amber-800' : 'bg-emerald-600 text-white' }} px-4 py-2.5 text-sm font-semibold shadow-sm transition {{ $topic->is_published ? 'hover:bg-amber-100' : 'hover:bg-emerald-500' }}">
                                    {{ $topic->is_published ? 'Unpublish Topic' : 'Publish Topic' }}
                                </button>
                            </form>
                        @else
                            <div class="space-y-2">
                                <button type="button" disabled class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-400">
                                    Publish Topic
                                </button>
                                <p class="text-sm text-slate-500">Need: {{ $publishBlockingReasons->join(', ') }}</p>
                            </div>
                        @endif
                    @endif
                </div>
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:col-span-2">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900">Chapters</h3>
                            <p class="mt-1 text-sm text-slate-500">Ordered by topic sequence.</p>
                        </div>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-slate-600">{{ $topic->chapters->count() }} total</span>
                    </div>

                    <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Order</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Chapter</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Modules</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Quizzes</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white">
                                @forelse($topic->chapters as $chapter)
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-semibold text-slate-900">#{{ $chapter->sort_order }}</td>
                                        <td class="px-4 py-3 text-sm text-slate-700">
                                            <div class="font-semibold text-slate-900">{{ $chapter->title }}</div>
                                            <div class="mt-1 text-xs text-slate-500">
                                                {{ \Illuminate\Support\Str::limit(trim(strip_tags($chapter->content ?? '')), 90) ?: 'No content provided.' }}
                                            </div>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-slate-700">{{ $chapter->modules->count() }}</td>
                                        <td class="px-4 py-3 text-sm text-slate-700">{{ $chapter->quizzes->count() }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-8 text-center text-sm text-slate-500">No chapters yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:col-span-2">
                    <h3 class="text-lg font-semibold text-slate-900">Quizzes</h3>
                    <div class="mt-4 space-y-3">
                        @forelse($topic->quizzes as $quiz)
                            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">{{ $quiz->title }}</div>
                        @empty
                            <p class="text-sm text-slate-500">No quizzes yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
