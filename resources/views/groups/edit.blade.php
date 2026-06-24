<x-app-layout>

<x-slot name="header">

<h2 class="text-3xl font-bold">
    Edit Group
</h2>

</x-slot>

<form
    method="POST"
    action="{{ route('groups.update',$group) }}">

    @csrf
    @method('PUT')

    <div class="bg-white rounded-3xl p-8 shadow-sm border">

        <input
            type="text"
            name="name"
            value="{{ $group->name }}"
            class="w-full rounded-xl border-slate-300">

        <textarea
            name="description"
            rows="4"
            class="w-full mt-4 rounded-xl border-slate-300">{{ $group->description }}</textarea>

        <select
            name="status"
            class="w-full mt-4 rounded-xl border-slate-300">

            <option
                value="active"
                @selected($group->status == 'active')>

                Active

            </option>

            <option
                value="inactive"
                @selected($group->status == 'inactive')>

                Inactive

            </option>

        </select>

    </div>

    <div class="bg-white rounded-3xl p-8 shadow-sm border mt-6">

        <h3 class="font-bold mb-4">
            Trainers
        </h3>

        @foreach($trainers as $trainer)

        <label class="block mb-3">

            <input
                type="checkbox"
                name="trainers[]"
                value="{{ $trainer->id }}"
                {{ $group->trainers->contains($trainer->id) ? 'checked' : '' }}>

            {{ $trainer->name }}

        </label>

        @endforeach

    </div>

    <div class="bg-white rounded-3xl p-8 shadow-sm border mt-6">

        <h3 class="font-bold mb-4">
            Learners
        </h3>

        @foreach($learners as $learner)

        <label class="block mb-3">

            <input
                type="checkbox"
                name="learners[]"
                value="{{ $learner->id }}"
                {{ $group->learners->contains($learner->id) ? 'checked' : '' }}>

            {{ $learner->name }}

        </label>

        @endforeach

    </div>

    <button
        class="mt-6 px-8 py-3 bg-indigo-600 text-white rounded-xl">

        Update Group

    </button>

</form>

</x-app-layout>