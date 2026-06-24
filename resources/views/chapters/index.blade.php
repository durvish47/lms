<x-app-layout>

<x-slot name="header">

<div class="flex justify-between items-center">

    <div>

        <h2 class="text-3xl font-bold text-slate-900">
            Chapters
        </h2>

        <p class="text-slate-500">
            Organize content into learning sections.
        </p>

    </div>

    <a
        href="{{ route('chapters.create') }}"
        class="px-5 py-3 bg-blue-600 text-white rounded-xl">

        + Create Chapter

    </a>

</div>
</x-slot>

<div class="py-8">

<div class="max-w-7xl mx-auto">

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach($chapters as $chapter)

            <div class="bg-white rounded-2xl p-6 shadow-sm border">

                <p class="text-sm text-blue-600 mb-2">
                    {{ $chapter->topic?->title }}
                </p>

                <h3 class="text-xl font-bold">
                    {{ $chapter->title }}
                </h3>

                <div class="mt-4 flex justify-between">

                    <span>
                        Order {{ $chapter->sort_order }}
                    </span>

                    <span class="{{ $chapter->is_published ? 'text-green-600' : 'text-amber-600' }}">
                        {{ $chapter->is_published ? 'Published' : 'Draft' }}
                    </span>

                </div>

            </div>

        @endforeach

    </div>

</div>

</div>

</x-app-layout>
