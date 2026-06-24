<x-app-layout>

<x-slot name="header">

<div class="bg-gradient-to-r from-indigo-600 via-blue-600 to-cyan-600 rounded-3xl p-8 text-white shadow-lg">


<div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-6">

    <div>

        <h1 class="text-4xl font-bold">
            Welcome Back 👋
        </h1>

        <p class="mt-3 text-indigo-100 text-lg">
            {{ auth()->user()->name }}
        </p>

        <p class="mt-2 text-indigo-200">
            Keep learning and improve your skills every day.
        </p>

    </div>

    <div class="text-center">

        <div class="text-6xl font-bold">
            {{ $totalProgress }}%
        </div>

        <div class="text-indigo-100 mt-2">
            Overall Progress
        </div>

    </div>

</div>


</div>

</x-slot>

<div class="py-8">

<div class="max-w-7xl mx-auto space-y-8">


<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

    <div class="bg-white rounded-3xl p-6 shadow-sm border">
        <div class="text-4xl mb-4">📚</div>
        <div class="text-sm text-slate-500">
            Enrolled Topics
        </div>
        <div class="text-3xl font-bold mt-2">
            {{ $enrolledTopics }}
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow-sm border">
        <div class="text-4xl mb-4">✅</div>
        <div class="text-sm text-slate-500">
            Completed Modules
        </div>
        <div class="text-3xl font-bold mt-2 text-green-600">
            {{ $completedModules }}
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow-sm border">
        <div class="text-4xl mb-4">⏳</div>
        <div class="text-sm text-slate-500">
            Pending Modules
        </div>
        <div class="text-3xl font-bold mt-2 text-amber-600">
            {{ $pendingModules }}
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow-sm border">
        <div class="text-4xl mb-4">🏆</div>
        <div class="text-sm text-slate-500">
            Best Quiz Score
        </div>
        <div class="text-3xl font-bold mt-2 text-indigo-600">
            {{ $bestScore }}%
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow-sm border">
        <div class="text-4xl mb-4">📝</div>
        <div class="text-sm text-slate-500">
            Quiz Attempts
        </div>
        <div class="text-3xl font-bold mt-2 text-blue-600">
            {{ $quizAttempts }}
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow-sm border">
        <div class="text-4xl mb-4">🎯</div>
        <div class="text-sm text-slate-500">
            Average Score
        </div>
        <div class="text-3xl font-bold mt-2 text-purple-600">
            {{ $averageScore }}%
        </div>
    </div>

</div>

<div class="grid lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2">

        <div class="bg-white rounded-3xl p-6 shadow-sm border">

            <div class="flex justify-between items-center mb-6">

                <h3 class="text-xl font-bold">
                    Continue Learning
                </h3>

                <a
                    href="{{ route('my-learning.index') }}"
                    class="px-5 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700">

                    Open Learning

                </a>

            </div>

            @forelse($activeEnrollments as $enrollment)

            <div class="p-5 rounded-2xl bg-slate-50 border mb-4">

                <div class="flex justify-between items-center">

                    <div>

                        <h4 class="font-semibold text-lg">
                            {{ $enrollment->topic?->title }}
                        </h4>

                        <p class="text-sm text-slate-500">
                            {{ ucfirst($enrollment->status) }}
                        </p>

                    </div>

                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm">
                        Active
                    </span>

                </div>

                <div class="mt-4">

                    <div class="flex justify-between text-sm mb-2">

                        <span>Progress</span>

                        <span>
                            {{ $enrollment->progress_percent ?? 0 }}%
                        </span>

                    </div>

                    <div class="w-full bg-slate-200 rounded-full h-2">

                        <div
                            class="bg-indigo-600 h-2 rounded-full"
                            style="width: {{ $enrollment->progress_percent ?? 0 }}%">
                        </div>

                    </div>

                </div>

            </div>

            @empty

            <div class="text-center py-12">

                <div class="text-6xl mb-4">
                    📖
                </div>

                <p class="text-slate-500 mb-4">
                    No active enrollments found.
                </p>

                <a
                    href="{{ route('courses.index') }}"
                    class="inline-flex items-center px-5 py-3 bg-indigo-600 text-white rounded-xl">

                    Browse Courses

                </a>

            </div>

            @endforelse

        </div>

    </div>

    <div>

        <div class="bg-white rounded-3xl p-6 shadow-sm border">

            <h3 class="text-xl font-bold mb-6">
                Quick Actions
            </h3>

            <div class="space-y-3">

                <a
                    href="{{ route('my-learning.index') }}"
                    class="block text-center px-4 py-3 bg-indigo-600 text-white rounded-xl">

                    Continue Learning

                </a>

                <a
                    href="{{ route('courses.index') }}"
                    class="block text-center px-4 py-3 border rounded-xl hover:bg-slate-50">

                    Browse Courses

                </a>

                <a
                    href="{{ route('my-quizzes.index') }}"
                    class="block text-center px-4 py-3 border rounded-xl hover:bg-slate-50">

                    My Quizzes

                </a>

            </div>

            <div class="mt-8">

                <h4 class="font-semibold mb-3">
                    Overall Completion
                </h4>

                <div class="text-4xl font-bold text-indigo-600">
                    {{ $totalProgress }}%
                </div>

                <div class="mt-4 w-full bg-slate-200 rounded-full h-3">

                    <div
                        class="bg-gradient-to-r from-indigo-600 to-blue-600 h-3 rounded-full"
                        style="width: {{ $totalProgress }}%">
                    </div>

                </div>

            </div>

        </div>
        <div class="bg-white rounded-3xl p-6 border shadow-sm">

    <h3 class="text-xl font-bold mb-5">
        My Achievements
    </h3>

    <div class="grid grid-cols-2 gap-4">

        @foreach(
            auth()->user()->badges
            as $badge
        )

        <div
            class="p-4 bg-slate-50 rounded-2xl text-center">

            <div class="text-4xl">

                {{ $badge->icon }}

            </div>

            <div
                class="font-semibold mt-2">

                {{ $badge->title }}

            </div>

        </div>

        @endforeach

    </div>

</div>
    </div>

</div>

<div class="bg-white rounded-3xl p-6 shadow-sm border">

    <h3 class="text-xl font-bold mb-6">
        Recent Quiz Activity
    </h3>

    @forelse($recentAttempts as $attempt)

    <div class="flex items-center gap-4 py-4 border-b last:border-b-0">

        <div class="text-3xl">

            @if($attempt->is_passed)
                🏆
            @else
                ❌
            @endif

        </div>

        <div class="flex-1">

            <div class="font-semibold">
                {{ $attempt->quiz?->title }}
            </div>

            <div class="text-sm text-slate-500">

                Score:
                {{ $attempt->score_percentage }}%

                •

                {{ $attempt->created_at->format('d M Y') }}

            </div>

        </div>

        @if($attempt->is_passed)

            <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm">
                Passed
            </span>

        @else

            <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm">
                Failed
            </span>

        @endif

    </div>

    @empty

    <div class="text-center py-12">

        <div class="text-6xl mb-4">
            💤
        </div>

        <p class="text-slate-500">
            No quiz attempts yet.
        </p>

    </div>

    @endforelse

</div>


</div>

</div>

</x-app-layout>
