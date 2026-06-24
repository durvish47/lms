<x-app-layout>

    <x-slot name="header">

        <div>

            <h2 class="page-title">
                Trainer Dashboard
            </h2>

            <p class="page-subtitle">
                Training Analytics
            </p>

        </div>

    </x-slot>

    <div class="space-y-8">

        <div class="grid md:grid-cols-3 lg:grid-cols-6 gap-6">

            <div class="dashboard-card">
                <div class="text-sm text-slate-500">
                    Topics
                </div>
                <div class="text-3xl font-bold">
                    {{ $topics }}
                </div>
            </div>

            <div class="dashboard-card">
                <div class="text-sm text-slate-500">
                    Questions
                </div>
                <div class="text-3xl font-bold">
                    {{ $questions }}
                </div>
            </div>

            <div class="dashboard-card">
                <div class="text-sm text-slate-500">
                    Quizzes
                </div>
                <div class="text-3xl font-bold">
                    {{ $quizzes }}
                </div>
            </div>

            <div class="dashboard-card">
                <div class="text-sm text-slate-500">
                    Learners
                </div>
                <div class="text-3xl font-bold">
                    {{ $learners }}
                </div>
            </div>

            <div class="dashboard-card">
                <div class="text-sm text-slate-500">
                    Attempts
                </div>
                <div class="text-3xl font-bold">
                    {{ $attempts }}
                </div>
            </div>

            <div class="dashboard-card">
                <div class="text-sm text-slate-500">
                    Avg Score
                </div>
                <div class="text-3xl font-bold">
                    {{ $averageScore }}%
                </div>
            </div>

        </div>

        <div class="page-card">

            <h3 class="text-xl font-bold mb-4">
                Recent Attempts
            </h3>

            <table>

                <thead>

                    <tr>

                        <th>Learner</th>
                        <th>Quiz</th>
                        <th>Score</th>
                        <th>Result</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($recentAttempts as $attempt)

                        <tr>

                            <td>
                                {{ $attempt->user->name }}
                            </td>

                            <td>
                                {{ $attempt->quiz->title }}
                            </td>

                            <td>
                                {{ $attempt->score_percentage }}%
                            </td>

                            <td>

                                @if($attempt->is_passed)

                                    <span class="badge-success">
                                        Passed
                                    </span>

                                @else

                                    <span class="badge-danger">
                                        Failed
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>