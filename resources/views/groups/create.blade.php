<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="page-title">Create Group</h2>
            <p class="page-subtitle">Search trainers and learners, then build the group from one organization at a time.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <form
                method="POST"
                action="{{ route('groups.store') }}"
                class="space-y-6"
                x-data="groupBuilder(
                    @js($trainers->map(fn ($trainer) => [
                        'id' => $trainer->id,
                        'name' => $trainer->name,
                        'organization_id' => $trainer->organization_id,
                        'organization_name' => $trainer->organization?->name,
                    ])),
                    @js($learners->map(fn ($learner) => [
                        'id' => $learner->id,
                        'name' => $learner->name,
                        'organization_id' => $learner->organization_id,
                        'organization_name' => $learner->organization?->name,
                    ])),
                    @js(old('trainers', [])),
                    @js(old('learners', []))
                )"
                x-init="init()"
            >
                @csrf

                <div class="page-card space-y-5">
                    <div class="space-y-2">
                        <label for="name">Group Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required>
                    </div>

                    <div class="space-y-2">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>
                    </div>
                </div>

                <div class="page-card space-y-5">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900">Assign Trainers</h3>
                            <p class="mt-1 text-sm text-slate-500">Pick one trainer to lock the group to that organization.</p>
                        </div>

                        <div class="w-full lg:max-w-sm">
                            <label for="trainer-search" class="sr-only">Search trainers</label>
                            <input id="trainer-search" type="search" x-model="trainerSearch" placeholder="Search trainers" class="rounded-xl border-slate-300">
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600" x-show="!activeOrganizationId" x-cloak>
                        Select one trainer to reveal learners from the same organization.
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        @forelse($trainers as $trainer)
                            <label
                                x-cloak
                                x-show="trainerVisible(@js([
                                    'id' => $trainer->id,
                                    'name' => $trainer->name,
                                    'organization_id' => $trainer->organization_id,
                                ]))"
                                class="flex items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:shadow-md"
                            >
                                <input
                                    type="checkbox"
                                    name="trainers[]"
                                    value="{{ $trainer->id }}"
                                    x-model="selectedTrainerIds"
                                    @change="syncSelection()"
                                    class="mt-1 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                >
                                <span class="min-w-0">
                                    <span class="block text-sm font-medium text-slate-900">{{ $trainer->name }}</span>
                                    <span class="block text-xs text-slate-500">{{ $trainer->organization?->name ?? 'Independent' }}</span>
                                </span>
                            </label>
                        @empty
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-500 md:col-span-2">No trainers available.</div>
                        @endforelse
                    </div>

                    <p class="text-sm text-slate-500" x-show="activeOrganizationId" x-cloak>
                        Trainers are now filtered to the selected organization.
                    </p>
                </div>

                <div class="page-card space-y-5">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900">Assign Learners</h3>
                            <p class="mt-1 text-sm text-slate-500">Learners appear only after a trainer is chosen.</p>
                        </div>

                        <div class="w-full lg:max-w-sm">
                            <label for="learner-search" class="sr-only">Search learners</label>
                            <input id="learner-search" type="search" x-model="learnerSearch" placeholder="Search learners" class="rounded-xl border-slate-300" :disabled="!activeOrganizationId">
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600" x-show="!activeOrganizationId" x-cloak>
                        Choose a trainer first to load the matching learners.
                    </div>

                    <div class="grid gap-4 md:grid-cols-2" x-show="activeOrganizationId" x-cloak>
                        @forelse($learners as $learner)
                            <label
                                x-cloak
                                x-show="learnerVisible(@js([
                                    'id' => $learner->id,
                                    'name' => $learner->name,
                                    'organization_id' => $learner->organization_id,
                                ]))"
                                class="flex items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 transition-all duration-200 ease-out hover:-translate-y-0.5 hover:shadow-md"
                            >
                                <input
                                    type="checkbox"
                                    name="learners[]"
                                    value="{{ $learner->id }}"
                                    x-model="selectedLearnerIds"
                                    class="mt-1 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                                >
                                <span class="min-w-0">
                                    <span class="block text-sm font-medium text-slate-900">{{ $learner->name }}</span>
                                    <span class="block text-xs text-slate-500">{{ $learner->organization?->name ?? 'Independent' }}</span>
                                </span>
                            </label>
                        @empty
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-500 md:col-span-2">No learners available.</div>
                        @endforelse
                    </div>

                    <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-4 text-sm text-slate-500" x-show="activeOrganizationId && !learners.some(learner => learner.organization_id === activeOrganizationId)" x-cloak>
                        No learners found for the selected organization.
                    </div>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('groups.index') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Save Group</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
