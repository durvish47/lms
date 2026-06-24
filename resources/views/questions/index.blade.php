<x-app-layout>
<x-slot name="header">

    <div class="flex justify-between items-center">

        <div>
            <h2 class="text-3xl font-bold text-slate-900">
                Question Bank
            </h2>

            <p class="text-slate-500 mt-1">
                Manage quiz questions and assessments.
            </p>
        </div>

        <a
            href="{{ route('questions.create') }}"
            class="px-5 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700">

            + Create Question

        </a>

    </div>

</x-slot>

<div class="py-8">

    <div class="max-w-7xl mx-auto">

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

            @forelse($questions as $question)

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">

                    <div class="flex justify-between items-center mb-4">

                        <span class="px-3 py-1 text-xs rounded-full bg-blue-100 text-blue-700 font-semibold">
                            {{ strtoupper($question->question_type) }}
                        </span>

                        <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700 font-semibold">
                            {{ $question->marks }} Marks
                        </span>

                    </div>

                    <p class="text-slate-800 font-medium line-clamp-4">
                        {{ $question->question_text }}
                    </p>

                </div>

            @empty

                <div class="col-span-full bg-white rounded-2xl p-16 text-center">

                    <div class="text-6xl mb-4">❓</div>

                    <h3 class="text-2xl font-bold">
                        No Questions Found
                    </h3>

                </div>

            @endforelse

        </div>

    </div>

</div>
</x-app-layout>
