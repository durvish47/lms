<x-app-layout>

<x-slot name="header">

<div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">


<div>

    <h2 class="text-3xl font-bold text-slate-900">
        Topics
    </h2>

    <p class="text-slate-500 mt-1">
        Manage learning topics, courses and enrollments.
    </p>

</div>

<a
    href="{{ route('topics.create') }}"
    class="px-5 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">

    + Create Topic

</a>


</div>

</x-slot>

<div class="py-8">

<div class="max-w-7xl mx-auto">

@if($topics->count())

<div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">

@foreach($topics as $topic)

<div class="bg-white rounded-3xl border border-slate-200 shadow-sm hover:shadow-lg transition overflow-hidden">


<div class="p-6">

    <div class="flex justify-between items-start mb-4">

        <div class="flex gap-2 flex-wrap">

            @if($topic->is_published)

                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                    Published
                </span>

            @else

                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">
                    Draft
                </span>

            @endif

            @if($topic->allow_self_enrollment)

                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">
                    Self Enrollment
                </span>

            @else

                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-slate-100 text-slate-600">
                    Assigned Only
                </span>

            @endif

        </div>

    </div>

    <h3 class="text-xl font-bold text-slate-900">

        {{ $topic->title }}

    </h3>

    <p class="text-slate-500 mt-3 line-clamp-3">

        {{ $topic->description ?: 'No description available.' }}

    </p>

    <div class="mt-6 border-t pt-4 space-y-3">

        <div class="flex justify-between">

            <span class="text-slate-500 text-sm">
                Organization
            </span>

            <span class="font-medium text-slate-800">
                {{ $topic->organization?->name ?? 'Independent' }}
            </span>

        </div>

        <div class="flex justify-between">

            <span class="text-slate-500 text-sm">
                Created By
            </span>

            <span class="font-medium text-slate-800">
                {{ $topic->creator?->name ?? 'System' }}
            </span>

        </div>

    </div>

</div>


</div>

@endforeach

</div>

@else

<div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-16 text-center">


<div class="text-7xl mb-6">
    📚
</div>

<h3 class="text-3xl font-bold text-slate-900">
    No Topics Found
</h3>

<p class="text-slate-500 mt-3">
    Create your first topic to start building courses.
</p>

<a
    href="{{ route('topics.create') }}"
    class="inline-block mt-6 px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700">

    Create First Topic

</a>


</div>

@endif

</div>

</div>

</x-app-layout>
