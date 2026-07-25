<x-app-layout>

<x-slot name="header">

<div class="bg-gradient-to-r from-green-500 via-emerald-500 to-teal-500 rounded-3xl p-10 text-white shadow-xl">

    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-6">

        <div>

            <div class="uppercase tracking-widest text-green-100 text-sm font-semibold">
                Learning Journey Complete
            </div>

            <h1 class="text-5xl font-bold mt-2">
                Course Completed
            </h1>

            <p class="mt-4 text-green-100 text-lg">
                Congratulations! You have successfully completed
                <span class="font-semibold">
                    {{ $topic->title }}
                </span>
            </p>

        </div>

        <div class="flex flex-col gap-3">

            <div class="bg-white/10 backdrop-blur rounded-3xl px-8 py-6 text-center">

                <div class="text-sm text-green-100">
                    Completion Status
                </div>

                <div class="text-4xl font-bold mt-2">
                    100%
                </div>

            </div>

            <a
                href="{{ route('study-ai.index', ['topic_id' => $topic->id]) }}"
                class="inline-flex items-center justify-center rounded-2xl bg-white px-5 py-3 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-50">

                Study with AI

            </a>

        </div>

    </div>

</div>

</x-slot>

<div class="py-8">

<div class="max-w-6xl mx-auto space-y-8">

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-10">

        <div class="flex flex-col md:flex-row items-center gap-8">

            <div class="text-8xl">
                🏆
            </div>

            <div class="flex-1">

                <h2 class="text-3xl font-bold text-slate-900">
                    Outstanding Work!
                </h2>

                <p class="text-slate-600 mt-3 text-lg">
                    You have completed all learning modules and reached the end of this course.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">

                    <span class="px-4 py-2 bg-green-100 text-green-700 rounded-full font-medium">
                        All modules completed
                    </span>

                    <span class="px-4 py-2 bg-blue-100 text-blue-700 rounded-full font-medium">
                        Learning path finished
                    </span>

                    <span class="px-4 py-2 bg-purple-100 text-purple-700 rounded-full font-medium">
                        Ready for assessment
                    </span>

                </div>

            </div>

        </div>

    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-8">

        <div class="flex items-center gap-4 mb-6">

            <div class="text-5xl">
                🎯
            </div>

            <div>

                <h2 class="text-2xl font-bold text-slate-900">
                    Final Assessment
                </h2>

                <p class="text-slate-500">
                    Validate your knowledge and unlock certification.
                </p>

            </div>

        </div>

        <div class="grid gap-4 md:grid-cols-3 mb-6">

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">

                <div class="text-sm text-slate-500">
                    Assessment Status
                </div>

                <div class="mt-2 font-semibold text-slate-900">
                    {{ $certificateStatus }}
                </div>

            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">

                <div class="text-sm text-slate-500">
                    Attempts Used
                </div>

                <div class="mt-2 font-semibold text-slate-900">
                    {{ $attemptCount }}
                    @if($quiz)
                        / {{ $quiz->max_attempts }}
                    @endif
                </div>

            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">

                <div class="text-sm text-slate-500">
                    Remaining Attempts
                </div>

                <div class="mt-2 font-semibold text-slate-900">
                    {{ $remainingAttempts ?? 'N/A' }}
                </div>

            </div>

        </div>

        @if($quiz)

            <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-6">

                <h3 class="font-bold text-lg text-slate-900">
                    {{ $quiz->title }}
                </h3>

                <p class="text-slate-600 mt-2">
                    Complete the final assessment to demonstrate your understanding of the course material.
                </p>

                <div class="mt-4 text-sm text-slate-600">
                    Pass mark: <span class="font-semibold">{{ $quiz->passing_percentage }}%</span>
                </div>

                @if($certificate)

                    <div class="mt-4 rounded-2xl bg-green-100 px-4 py-3 text-green-800 font-medium">
                        Certificate already issued for this course.
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">

                        <a
                            href="{{ route('certificates.show', $certificate) }}"
                            class="inline-flex items-center px-6 py-3 bg-green-600 text-white rounded-2xl font-semibold hover:bg-green-700 transition">

                            View Certificate

                        </a>

                        <a
                            href="{{ route('certificates.download', $certificate) }}"
                            class="inline-flex items-center px-6 py-3 bg-slate-700 text-white rounded-2xl font-semibold hover:bg-slate-800 transition">

                            Download Certificate

                        </a>

                    </div>

                @elseif($remainingAttempts > 0)

                    <div class="mt-6">

                        <a
                            href="{{ route('quizzes.start', $quiz) }}"
                            class="inline-flex items-center px-8 py-4 bg-indigo-600 text-white rounded-2xl font-semibold hover:bg-indigo-700 transition">

                            Start Final Assessment →

                        </a>

                    </div>

                @else

                    <div class="mt-4 rounded-2xl bg-amber-100 px-4 py-3 text-amber-800 font-medium">
                        Assessment attempts exhausted.
                    </div>

                @endif

            </div>

        @else

            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6">

                <div class="flex items-center gap-3">

                    <div class="text-3xl">
                        ⚠️
                    </div>

                    <div>

                        <h3 class="font-semibold text-amber-800">
                            No Assessment Available
                        </h3>

                        <p class="text-amber-700 mt-1">
                            A final assessment has not been assigned to this course yet.
                        </p>

                    </div>

                </div>

            </div>

        @endif

    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-8">

        <div class="flex items-center gap-4 mb-6">

            <div class="text-5xl">
                🧾
            </div>

            <div>

                <h2 class="text-2xl font-bold text-slate-900">
                    Certification
                </h2>

                <p class="text-slate-500">
                    Earn your certificate after successfully passing the final assessment.
                </p>

            </div>

        </div>

        @if($certificate)

            <div class="bg-green-50 border border-green-200 rounded-2xl p-6">

                <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

                    <div>

                        <h3 class="font-semibold text-slate-900">
                            Certificate of Completion
                        </h3>

                        <p class="text-slate-500 mt-2">
                            Issued on {{ $certificate->issued_at->format('d M Y') }}
                        </p>

                    </div>

                    <span class="px-4 py-2 bg-green-100 text-green-700 rounded-full font-medium">
                        Issued
                    </span>

                </div>

            </div>

        @else

            <div class="bg-slate-50 border rounded-2xl p-6">

                <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

                    <div>

                        <h3 class="font-semibold text-slate-900">
                            Certificate of Completion
                        </h3>

                        <p class="text-slate-500 mt-2">
                            {{ $certificateStatus }}
                        </p>

                    </div>

                    <span class="px-4 py-2 bg-slate-200 text-slate-600 rounded-full font-medium">
                        Pending
                    </span>

                </div>

            </div>

        @endif

    </div>

    <div class="flex flex-wrap gap-4 justify-center">

        <a
            href="{{ route('my-learning.index') }}"
            class="px-6 py-3 bg-slate-200 text-slate-800 rounded-2xl font-medium hover:bg-slate-300">

            Back to My Learning

        </a>

        <a
            href="{{ route('learner-dashboard') }}"
            class="px-6 py-3 bg-indigo-600 text-white rounded-2xl font-medium hover:bg-indigo-700">

            Go to Dashboard

        </a>

    </div>

</div>

</div>

</x-app-layout>
