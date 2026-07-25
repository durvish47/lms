<x-app-layout>

    <x-slot name="header">

        <div>
            <h2 class="text-3xl font-bold text-slate-900">
                My Learning
            </h2>

            <p class="mt-1 text-slate-500">
                Continue your enrolled courses and track your learning journey.
            </p>
        </div>

    </x-slot>

    <div class="py-8">

        <div class="mx-auto max-w-7xl space-y-6">

            @forelse($learningData as $item)

                <div
                    class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:border-blue-300 hover:shadow-xl">

                    <div class="p-8">

                        <div class="flex flex-col gap-8 xl:flex-row xl:items-center xl:justify-between">

                            <div class="flex-1">

                                <div class="mb-3 flex items-center gap-3">

                                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                        COURSE
                                    </span>

                                    @if($item['progress'] == 100)

                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            COMPLETED
                                        </span>

                                    @endif

                                </div>

                                <h3 class="text-2xl font-bold text-slate-900">
                                    {{ $item['topic']->title }}
                                </h3>

                                <p class="mt-3 text-slate-500">
                                    {{ $item['topic']->description }}
                                </p>

                                <div class="mt-6">

                                    <div class="mb-2 flex items-center justify-between">

                                        <span class="text-sm font-medium text-slate-600">
                                            Course Progress
                                        </span>

                                        <span class="text-sm font-bold text-blue-600">
                                            {{ $item['progress'] }}%
                                        </span>

                                    </div>

                                    <div class="h-3 w-full overflow-hidden rounded-full bg-slate-200">

                                        <div
                                            class="h-3 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 transition-all duration-500"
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

                                <div class="mb-4">
                                    <a
                                        href="{{ route('study-ai.index', ['topic_id' => $item['topic']->id]) }}"
                                        class="inline-flex w-full items-center justify-center rounded-xl border border-indigo-200 bg-indigo-50 px-5 py-3 font-medium text-indigo-700 transition hover:bg-indigo-100">

                                        Study with AI

                                    </a>
                                </div>

                                @if($item['next_module'])

                                    <div class="rounded-2xl border bg-slate-50 p-5">

                                        <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                            Next Module
                                        </div>

                                        <div class="mt-2 font-semibold text-slate-900">
                                            {{ $item['next_module']->title }}
                                        </div>

                                        <a
                                            href="{{ route('topics.learn', $item['topic']) }}"
                                            class="mt-5 inline-flex w-full items-center justify-center rounded-xl bg-blue-600 px-5 py-3 font-medium text-white transition hover:bg-blue-700">

                                            Open Course →

                                        </a>

                                    </div>

                                @elseif($item['has_certificate'])

                                    <div class="rounded-2xl border border-green-200 bg-green-50 p-5 text-center">

                                        <div class="mb-2 text-4xl">
                                            🏆
                                        </div>

                                        <div class="font-bold text-green-700">
                                            Certificate Earned
                                        </div>

                                        <div class="mt-1 text-sm text-green-600">
                                            Course completed successfully
                                        </div>

                                        <a
                                            href="{{ route('certificates.show', $item['certificate_id']) }}"
                                            class="mt-4 block rounded-xl bg-green-600 py-3 text-white transition hover:bg-green-700">

                                            View Certificate

                                        </a>

                                    </div>

                                @else

                                    <div class="rounded-2xl border border-yellow-200 bg-yellow-50 p-5 text-center">

                                        <div class="mb-2 text-4xl">
                                            🎯
                                        </div>

                                        <div class="font-bold text-yellow-700">
                                            Final Assessment Pending
                                        </div>

                                        <div class="mt-1 text-sm text-yellow-600">
                                            Take the final assessment
                                        </div>

                                        <a
                                            href="{{ route('topic.completed', $item['topic']) }}"
                                            class="mt-4 block rounded-xl bg-yellow-500 py-3 text-white transition hover:bg-yellow-600">

                                            Continue

                                        </a>

                                    </div>

                                @endif

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="rounded-3xl border border-slate-200 bg-white p-16 text-center shadow-sm">

                    <div class="mb-6 text-7xl">
                        📚
                    </div>

                    <h3 class="text-3xl font-bold text-slate-900">
                        No Enrolled Courses
                    </h3>

                    <p class="mx-auto mt-3 max-w-md text-slate-500">
                        You are not enrolled in any learning topics yet.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</x-app-layout>
