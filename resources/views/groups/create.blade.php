<x-app-layout>

<x-slot name="header">

<h2 class="text-3xl font-bold">
    Create Group
</h2>

</x-slot>

<form
    method="POST"
    action="{{ route('groups.store') }}"
    class="space-y-6">

    @csrf

    <div class="bg-white rounded-3xl p-8 shadow-sm border">

        <div>

            <label class="font-semibold">
                Group Name
            </label>

            <input
                type="text"
                name="name"
                class="w-full mt-2 rounded-xl border-slate-300"
                required>

        </div>

        <div class="mt-6">

            <label class="font-semibold">
                Description
            </label>

            <textarea
                name="description"
                rows="4"
                class="w-full mt-2 rounded-xl border-slate-300">
            </textarea>

        </div>

    </div>

    <div class="bg-white rounded-3xl p-8 shadow-sm border">

        <h3 class="text-xl font-bold mb-5">
            Assign Trainers
        </h3>

        <div class="grid md:grid-cols-2 gap-4">

            @foreach($trainers as $trainer)

            <label
                class="border rounded-xl p-4 flex gap-3">

                <input
                    type="checkbox"
                    name="trainers[]"
                    value="{{ $trainer->id }}">

                {{ $trainer->name }}

            </label>

            @endforeach

        </div>

    </div>

    <div class="bg-white rounded-3xl p-8 shadow-sm border">

        <h3 class="text-xl font-bold mb-5">
            Assign Learners
        </h3>

        <div class="grid md:grid-cols-2 gap-4">

            @foreach($learners as $learner)

            <label
                class="border rounded-xl p-4 flex gap-3">

                <input
                    type="checkbox"
                    name="learners[]"
                    value="{{ $learner->id }}">

                {{ $learner->name }}

            </label>

            @endforeach

        </div>

    </div>

    <button
        class="px-8 py-3 bg-indigo-600 text-white rounded-xl">

        Save Group

    </button>

</form>

</x-app-layout>