<x-app-layout>

<x-slot name="header">

<div class="flex justify-between">

    <div>

        <h2 class="text-3xl font-bold">

            {{ $group->name }}

        </h2>

        <p class="text-slate-500">

            {{ $group->description }}

        </p>

    </div>

    <a
        href="{{ route('groups.edit',$group) }}"
        class="px-5 py-3 bg-indigo-600 text-white rounded-xl">

        Edit

    </a>

</div>

</x-slot>

<div class="grid lg:grid-cols-2 gap-6">

<div class="bg-white rounded-3xl p-8 shadow-sm border">

    <h3 class="text-xl font-bold mb-5">

        Trainers

    </h3>

    @foreach($group->trainers as $trainer)

        <div class="border-b py-3">

            {{ $trainer->name }}

        </div>

    @endforeach

</div>

<div class="bg-white rounded-3xl p-8 shadow-sm border">

    <h3 class="text-xl font-bold mb-5">

        Learners

    </h3>

    @foreach($group->learners as $learner)

        <div class="border-b py-3">

            {{ $learner->name }}

        </div>

    @endforeach

</div>

</div>

</x-app-layout>