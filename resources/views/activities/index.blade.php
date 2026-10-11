<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Activity</h2>
                <p class="mt-1 text-sm text-slate-500">Review the latest platform events and narrow them down with multi-select filters.</p>
            </div>

            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section class="grid gap-4 md:grid-cols-4">
                <div class="page-card">
                    <div class="text-sm font-medium text-slate-500">Filtered Events</div>
                    <div class="mt-2 text-3xl font-semibold text-slate-900">{{ $summary['total'] }}</div>
                </div>
                <div class="page-card">
                    <div class="text-sm font-medium text-slate-500">Today</div>
                    <div class="mt-2 text-3xl font-semibold text-emerald-600">{{ $summary['today'] }}</div>
                </div>
                <div class="page-card">
                    <div class="text-sm font-medium text-slate-500">Authors</div>
                    <div class="mt-2 text-3xl font-semibold text-indigo-600">{{ $summary['authors'] }}</div>
                </div>
                <div class="page-card">
                    <div class="text-sm font-medium text-slate-500">Organizations</div>
                    <div class="mt-2 text-3xl font-semibold text-cyan-600">{{ $summary['organizations'] }}</div>
                </div>
            </section>

            <form method="GET" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-6">
                <label for="activity-search" class="sr-only">Search activities</label>
                <input id="activity-search" type="text" name="search" value="{{ request('search') }}" placeholder="Search activities" class="rounded-xl border-slate-300 md:col-span-2">

                <x-searchable-multi-select
                    name="activity_types"
                    label="Activity Types"
                    placeholder="Select activity types"
                    :options="$activityTypes"
                    :selected="request()->collect('activity_types')->map(fn ($id) => (string) $id)->all()"
                />

                <x-searchable-multi-select
                    name="author_ids"
                    label="Authors"
                    placeholder="Select authors"
                    :options="$authors"
                    :selected="request()->collect('author_ids')->map(fn ($id) => (string) $id)->all()"
                />

                @if(auth()->user()->isSuperAdmin())
                    <x-searchable-multi-select
                        name="organization_ids"
                        label="Organizations"
                        placeholder="Select organizations"
                        :options="$organizations"
                        :selected="request()->collect('organization_ids')->map(fn ($id) => (string) $id)->all()"
                    />
                @endif

                <x-searchable-multi-select
                    name="days"
                    label="Days"
                    placeholder="Select days"
                    :options="$days"
                    :selected="request()->collect('days')->map(fn ($id) => (string) $id)->all()"
                />

                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-700">From date</span>
                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full rounded-xl border-slate-300">
                </label>

                <label class="space-y-2">
                    <span class="text-sm font-medium text-slate-700">To date</span>
                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full rounded-xl border-slate-300">
                </label>

                <div class="flex items-end gap-2 md:col-span-2">
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700">
                        Filter
                    </button>
                    <a href="{{ route('activities.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                        Reset
                    </a>
                </div>
            </form>

            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                @if($paginatedActivities->isEmpty())
                    <div class="p-12 text-center">
                        <div class="mx-auto inline-flex rounded-2xl bg-slate-100 p-4 text-slate-500">
                            <x-icon name="clock" class="h-8 w-8" />
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-slate-900">No activities found</h3>
                        <p class="mt-2 text-sm text-slate-500">Try widening your filters or clear them to see the latest feed.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Activity</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Author</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Organization</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">When</th>
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Open</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white">
                                @foreach($paginatedActivities as $activity)
                                    @php
                                        $toneClasses = [
                                            'emerald' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                            'cyan' => 'bg-cyan-50 text-cyan-600 border-cyan-100',
                                            'violet' => 'bg-violet-50 text-violet-600 border-violet-100',
                                            'amber' => 'bg-amber-50 text-amber-600 border-amber-100',
                                            'slate' => 'bg-slate-100 text-slate-600 border-slate-200',
                                        ];
                                        $toneClass = $toneClasses[$activity['tone']] ?? $toneClasses['slate'];
                                    @endphp
                                    <tr class="transition hover:bg-slate-50">
                                        <td class="px-6 py-4">
                                            <div class="flex items-start gap-4">
                                                <div class="inline-flex rounded-2xl border p-3 {{ $toneClass }}">
                                                    <x-icon :name="$activity['icon']" class="h-6 w-6" />
                                                </div>
                                                <div class="min-w-0">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <p class="font-semibold text-slate-900">{{ $activity['title'] }}</p>
                                                        <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">{{ $activity['type_label'] }}</span>
                                                    </div>
                                                    <p class="mt-1 text-sm leading-6 text-slate-500">{{ $activity['description'] }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-slate-700">
                                            {{ $activity['author_name'] ?? 'System' }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-slate-700">
                                            {{ $activity['organization_name'] ?? 'Global' }}
                                        </td>
                                        <td class="px-6 py-4 text-sm text-slate-700">
                                            <div class="font-medium text-slate-900">{{ $activity['occurred_at']->format('d M Y') }}</div>
                                            <div class="text-xs text-slate-500">{{ $activity['occurred_at']->format('h:i A') }} · {{ $activity['day'] }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <a href="{{ $activity['href'] }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                                Open
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            @if($paginatedActivities->hasPages())
                <div>
                    {{ $paginatedActivities->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
