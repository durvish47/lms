<x-app-layout>


<x-slot name="header">

    <div>
        <h2 class="text-3xl font-bold text-slate-900">
            My Learning
        </h2>

        <p class="text-slate-500 mt-1">
            Continue your enrolled courses and track your learning journey.
        </p>
    </div>

</x-slot>

<div class="py-8">

    <div class="max-w-7xl mx-auto space-y-6">

        @forelse($learningData as $item)

            <a
                href="{{ route('topics.learn', $item['topic']) }}"
                class="block bg-white rounded-3xl border border-slate-200 shadow-sm hover:shadow-xl hover:border-blue-300 transition-all duration-300 overflow-hidden">

                <div class="p-8">

                    <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-8">

                        <div class="flex-1">

                            <div class="flex items-center gap-3 mb-3">

                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">
                                    COURSE
                                </span>

                                @if($item['progress'] == 100)

                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                        COMPLETED
                                    </span>

                                @endif

                            </div>

                            <h3 class="text-2xl font-bold text-slate-900">
                                {{ $item['topic']->title }}
                            </h3>

                            <p class="text-slate-500 mt-3">
                                {{ $item['topic']->description }}
                            </p>

                            <div class="mt-6">

                                <div class="flex justify-between items-center mb-2">

                                    <span class="text-sm font-medium text-slate-600">
                                        Course Progress
                                    </span>

                                    <span class="text-sm font-bold text-blue-600">
                                        {{ $item['progress'] }}%
                                    </span>

                                </div>

                                <div class="w-full h-3 bg-slate-200 rounded-full overflow-hidden">

                                    <div
                                        class="h-3 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full transition-all duration-500"
                                        style="width: {{ $item['progress'] }}%">
                                    </div>

                                </div>

                            </div>

                            <div class="mt-5 flex flex-wrap gap-6 text-sm">

                                <div>
                                    <span class="font-bold text-slate-900">
                                        {{ $item['completed_modules'] }}
                                    </span>
                                    <span class="text-slate-500">
                                        Completed
                                    </span>
                                </div>

                                <div>
                                    <span class="font-bold text-slate-900">
                                        {{ $item['total_modules'] }}
                                    </span>
                                    <span class="text-slate-500">
                                        Total Modules
                                    </span>
                                </div>

                            </div>

                        </div>

                        <div class="w-full xl:w-72">

                            @if($item['next_module'])

                                <div class="bg-slate-50 border rounded-2xl p-5">

                                    <div class="text-xs uppercase tracking-wide text-slate-500 font-semibold">
                                        Next Module
                                    </div>

                                    <div class="mt-2 font-semibold text-slate-900">
                                        {{ $item['next_module']->title }}
                                    </div>

                                    <div class="mt-5">

                                        <span class="inline-flex items-center justify-center w-full px-5 py-3 bg-blue-600 text-white rounded-xl font-medium">
                                            Open Course →
                                        </span>

                                    </div>

                                </div>

                            @else

@if($item['has_certificate'])

<div class="bg-green-50 border border-green-200 rounded-2xl p-5 text-center">

    <div class="text-4xl mb-2">
        🏆
    </div>

    <div class="font-bold text-green-700">
        Certificate Earned
    </div>

    <div class="text-sm text-green-600 mt-1">
        Course completed successfully
    </div>

    <a
        href="{{ route(
            'certificates.show',
            $item['certificate_id']
        ) }}"
        class="block mt-4 py-3 bg-green-600 text-white rounded-xl">

        View Certificate

    </a>

</div>

@else

<div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-5 text-center">

    <div class="text-4xl mb-2">
        🎯
    </div>

    <div class="font-bold text-yellow-700">
        Final Assessment Pending
    </div>

    <div class="text-sm text-yellow-600 mt-1">
        Take the final assessment
    </div>

    <a
        href="{{ route(
            'topic.completed',
            $item['topic']
        ) }}"
        class="block mt-4 py-3 bg-yellow-500 text-white rounded-xl">

        Continue

    </a>

</div>

                            @endif

                        </div>

                    </div>

                </div>

            </a>

        @empty

            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-16 text-center">

                <div class="text-7xl mb-6">
                    📚
                </div>

                <h3 class="text-3xl font-bold text-slate-900">
                    No Enrolled Courses
                </h3>

                <p class="text-slate-500 mt-3 max-w-md mx-auto">
                    You are not enrolled in any learning topics yet.
                </p>

            </div>

        @endforelse

    </div>

</div>


</x-app-layout>
