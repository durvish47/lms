<x-app-layout>

<x-slot name="header">

<div class="flex justify-between items-center">

    <div>

        <h2 class="text-3xl font-bold">
            Groups
        </h2>

        <p class="text-slate-500">
            Manage training groups and batches
        </p>

    </div>

    <a
        href="{{ route('groups.create') }}"
        class="px-5 py-3 bg-indigo-600 text-white rounded-xl">

        + Create Group

    </a>

</div>

</x-slot>

<div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">

@foreach($groups as $group)

<div class="bg-white rounded-3xl border shadow-sm p-6">

    <h3 class="text-xl font-bold">

        {{ $group->name }}

    </h3>

    <p class="text-slate-500 mt-2">

        {{ $group->description }}

    </p>

    <div class="mt-5 space-y-2">

        <div>
            👨‍🏫 Trainers:
            {{ $group->trainers->count() }}
        </div>

        <div>
            👨‍🎓 Learners:
            {{ $group->learners->count() }}
        </div>

    </div>

    <a
        href="{{ route('groups.show',$group) }}"
        class="block mt-5 text-center bg-indigo-600 text-white py-3 rounded-xl">

        Open Group

    </a>

</div>

@endforeach

</div>

</x-app-layout>