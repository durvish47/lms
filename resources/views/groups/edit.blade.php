<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="text-2xl font-semibold text-slate-900">Edit Group</h2>
            <p class="text-sm text-slate-500">Search trainers and learners, then keep the group inside one organization.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-6xl space-y-4 px-4 sm:px-6 lg:px-8">
            <form
                method="POST"
                action="{{ route('groups.update', $group) }}"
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
                    @js(old('trainers', $group->trainers->pluck('id')->all())),
                    @js(old('learners', $group->learners->pluck('id')->all()))
                )"
                x-init="init()"
            >
                @csrf
                @method('PUT')

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-5">
                    <div class="space-y-2">
                        <label for="name" class="text-sm font-medium text-slate-700">Group Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $group->name) }}" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                    </div>

                    <div class="space-y-2">
                        <label for="description" class="text-sm font-medium text-slate-700">Description</label>
                        <textarea id="description" name="description" rows="4" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5">{{ old('description', $group->description) }}</textarea>
                    </div>

                    <div class="space-y-2">
                        <label for="status" class="text-sm font-medium text-slate-700">Status</label>
                        <select id="status" name="status" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5">
                            <option value="active" @selected(old('status', $group->status) === 'active')>Active</option>
                            <option value="inactive" @selected(old('status', $group->status) === 'inactive')>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="page-card space-y-5">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900">Trainers</h3>
                            <p class="mt-1 text-sm text-slate-500">Search and keep the selected trainers within the same organization.</p>
                        </div>

                        <div class="w-full lg:max-w-sm">
                            <label for="trainer-search" class="sr-only">Search trainers</label>
                            <input id="trainer-search" type="search" x-model="trainerSearch" placeholder="Search trainers" class="rounded-xl border-slate-300">
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600" x-show="!activeOrganizationId" x-cloak>
                        Select a trainer to lock the group to that organization.
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        @foreach($trainers as $trainer)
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
                                    {{ $group->trainers->contains($trainer->id) ? 'checked' : '' }}
                                >
                                <span class="min-w-0">
                                    <span class="block text-sm font-medium text-slate-900">{{ $trainer->name }}</span>
                                    <span class="block text-xs text-slate-500">{{ $trainer->organization?->name ?? 'Independent' }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>

                    <p class="text-sm text-slate-500" x-show="activeOrganizationId" x-cloak>
                        Trainers from other organizations stay hidden while a trainer is selected.
                    </p>
                </div>

                <div class="page-card space-y-5">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900">Learners</h3>
                            <p class="mt-1 text-sm text-slate-500">Learners are filtered to the organization of the selected trainer.</p>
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
                        @foreach($learners as $learner)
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
                                    {{ $group->learners->contains($learner->id) ? 'checked' : '' }}
                                >
                                <span class="min-w-0">
                                    <span class="block text-sm font-medium text-slate-900">{{ $learner->name }}</span>
                                    <span class="block text-xs text-slate-500">{{ $learner->organization?->name ?? 'Independent' }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('groups.show', $group) }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">Update Group</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
