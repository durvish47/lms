<x-app-layout>

<x-slot name="header">

<div>


<h2 class="text-3xl font-bold text-slate-900">
    Explore Courses
</h2>

<p class="text-slate-500 mt-1">
    Discover courses available for self enrollment.
</p>


</div>

</x-slot>

<div class="py-8">

<div class="max-w-7xl mx-auto">

@if($topics->isNotEmpty())

<div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">

@foreach($topics as $topic)

<div class="bg-white rounded-3xl border border-slate-200 shadow-sm hover:shadow-lg transition">


<div class="p-6">

    <div class="flex justify-between items-center mb-4">

        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">
            Self Enrollment
        </span>

        <span class="text-sm text-slate-500">
            {{ $topic->chapters->count() }}
            Chapters
        </span>

    </div>

    <h3 class="text-2xl font-bold text-slate-900">

        {{ $topic->title }}

    </h3>

    <p class="text-slate-500 mt-3 min-h-[72px]">

        {{ $topic->description }}

    </p>

    <div class="mt-6">

        <form
            method="POST"
            action="{{ route('courses.enroll',$topic) }}">

            @csrf

            <button
                type="submit"
                class="w-full py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700">

                Enroll Now

            </button>

        </form>

    </div>

</div>

@if($topics->hasPages())
    <div class="mt-8">
        {{ $topics->links() }}
    </div>
@endif

</div>

@endforeach

</div>

@else

<div class="bg-white rounded-3xl border border-slate-200 p-16 text-center">


<div class="text-6xl mb-4">
    📚
</div>

<h3 class="text-2xl font-bold">
    No Courses Available
</h3>

<p class="text-slate-500 mt-2">
    There are currently no self-enrollable courses.
</p>


</div>

@endif

</div>

</div>

</x-app-layout>