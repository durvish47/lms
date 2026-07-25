<x-app-layout>

<x-slot name="header">

<div class="bg-gradient-to-r from-indigo-600 via-blue-600 to-cyan-600 rounded-3xl p-10 text-white shadow-xl">

    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-6">

        <div>

            <div class="uppercase tracking-widest text-indigo-100 text-sm font-semibold">
                Learning Path
            </div>

            <h1 class="text-4xl lg:text-5xl font-bold mt-2">
                {{ $topic->title }}
            </h1>

            <p class="mt-4 text-indigo-100 max-w-3xl">
                {{ $topic->description }}
            </p>

        </div>

        <div class="flex flex-col gap-3">
            <div class="bg-white/10 backdrop-blur rounded-2xl px-6 py-5 min-w-[220px]">

                <div class="text-sm text-indigo-100">
                    Overall Progress
                </div>

                <div class="text-4xl font-bold mt-2">
                    {{ $progress }}%
                </div>

            </div>

            <a
                href="{{ route('study-ai.index', ['topic_id' => $topic->id]) }}"
                class="inline-flex items-center justify-center rounded-2xl bg-white px-5 py-3 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-50">

                Study with AI

            </a>
        </div>

    </div>

</div>

</x-slot>

<div class="py-8">

<div class="max-w-7xl mx-auto space-y-8">

    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-6">

        <div class="bg-white rounded-2xl p-6 border shadow-sm">
            <div class="text-sm text-slate-500">Chapters</div>
            <div class="text-3xl font-bold mt-2">
                {{ $topic->chapters->count() }}
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border shadow-sm">
            <div class="text-sm text-slate-500">Modules</div>
            <div class="text-3xl font-bold mt-2">
                {{ $totalModules }}
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border shadow-sm">
            <div class="text-sm text-slate-500">Quizzes</div>
            <div class="text-3xl font-bold mt-2">
                {{ $topic->quizzes->count() }}
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border shadow-sm">
            <div class="text-sm text-slate-500">Progress</div>
            <div class="text-3xl font-bold mt-2 text-indigo-600">
                {{ $progress }}%
            </div>
        </div>

    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">

        <div class="flex justify-between items-center mb-4">

            <h2 class="text-xl font-bold text-slate-900">
                Course Progress
            </h2>

            <span class="font-semibold text-indigo-600">
                {{ $completedModules }} / {{ $totalModules }}
                ({{ $progress }}%)
            </span>

        </div>

        <div class="w-full bg-slate-200 rounded-full h-4 overflow-hidden">

            <div
                class="bg-gradient-to-r from-indigo-600 to-blue-600 h-4 rounded-full transition-all duration-500"
                style="width: {{ $progress }}%">
            </div>

        </div>

    </div>

    @foreach($topic->chapters->sortBy('sort_order') as $chapter)

        @if($chapter->modules->count())

        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">

            <div class="border-b bg-slate-50 px-8 py-6">

                <div class="flex justify-between items-center">

                    <div>

                        <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold">
                            Chapter {{ $chapter->sort_order }}
                        </div>

                        <h2 class="text-2xl font-bold text-slate-900 mt-1">
                            {{ $chapter->title }}
                        </h2>

                        <p class="text-slate-500 mt-2">
                            {{ $chapter->description }}
                        </p>

                    </div>

                    <span class="px-4 py-2 bg-indigo-100 text-indigo-700 rounded-full text-sm font-medium">
                        {{ $chapter->modules->count() }} Modules
                    </span>

                </div>

            </div>

            <div class="p-8">

                <div class="grid gap-4">

                    @foreach($chapter->modules->sortBy('sort_order') as $module)

                    @php
                        $isCompleted = in_array(
                            $module->id,
                            $completedModuleIds
                        );
                    @endphp

                    <div class="border border-slate-200 rounded-2xl p-5 hover:border-indigo-300 hover:shadow-md transition">

                        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-4">

                            <div>

                                <div class="flex items-center gap-3 mb-2">

                                    <span class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-sm font-bold">
                                        {{ $module->sort_order }}
                                    </span>

                                    <span class="text-xs uppercase tracking-wider text-slate-500 font-medium">
                                        {{ strtoupper($module->content_type) }}
                                    </span>

                                    @if($module->id == $nextModuleId)

                                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">
                                            Continue Here
                                        </span>

                                    @endif

                                </div>

                                <h3 class="text-lg font-semibold text-slate-900">
                                    {{ $module->title }}
                                </h3>

                            </div>

                            <div class="flex items-center gap-3">

                                @if($isCompleted)

                                    <span class="px-3 py-2 bg-green-100 text-green-700 rounded-xl text-sm font-semibold">
                                        ✓ Completed
                                    </span>

                                @endif

                                <a
                                    href="{{ route('modules.learn', $module) }}"
                                    class="px-6 py-3 bg-indigo-600 text-white rounded-xl font-medium hover:bg-indigo-700 transition">

                                    {{ $isCompleted ? 'Review' : 'Start Module' }}

                                </a>

                            </div>

                        </div>

                    </div>

                    @endforeach

                </div>

            </div>

        </div>

        @endif

    @endforeach

    @if($progress == 100)

    <div class="bg-green-50 border border-green-200 rounded-3xl p-8">

        <div class="flex items-center gap-4">

            <div class="text-6xl">
                🏆
            </div>

            <div>

                <h2 class="text-3xl font-bold text-green-700">
                    Course Completed
                </h2>

                <p class="text-green-600 mt-2">
                    Congratulations! You have completed all modules in this course.
                </p>

            </div>

        </div>

    </div>

    @endif

    @if($progress == 100 && $topic->finalAssessmentQuiz)

    <div class="bg-gradient-to-r from-indigo-600 to-blue-600 rounded-3xl p-8 text-white">

        <div class="flex justify-between items-center">

            <div>

                <h2 class="text-3xl font-bold">
                    🎯 Final Assessment Available
                </h2>

                <p class="text-indigo-100 mt-2">
                    Complete the final assessment and validate your learning.
                </p>

            </div>

            <a
                href="{{ route('quizzes.start', $topic->finalAssessmentQuiz) }}"
                class="px-6 py-3 bg-white text-indigo-700 font-semibold rounded-xl">

                Start Quiz

            </a>

        </div>

    </div>

    @endif

</div>

</div>

</x-app-layout>
