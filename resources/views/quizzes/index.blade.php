<x-app-layout>

    <x-slot name="header">

        <div class="flex justify-between items-center">

            <h2>Quizzes</h2>

            <a
                href="{{ route('quizzes.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded">

                Create Quiz

            </a>

        </div>

    </x-slot>

    <div class="py-6">

        <div class="max-w-7xl mx-auto bg-white p-6 shadow rounded">

            <table class="min-w-full border">

                <thead>

                    <tr>
                        <th class="border p-2">Title</th>
                        <th class="border p-2">Topic</th>
                        <th class="border p-2">Chapter</th>
                        <th class="border p-2">Time Limit</th>
                        <th class="border p-2">Pass %</th>
                        <th class="border p-2">Attempts</th>
                        <th class="border p-2">Status</th>
                        <th class="border p-2">Actions</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($quizzes as $quiz)

                        <tr>

                            <td class="border p-2">
                                {{ $quiz->title }}
                            </td>

                            <td class="border p-2">
                                {{ $quiz->topic?->title ?? '-' }}
                            </td>

                            <td class="border p-2">
                                {{ $quiz->chapter?->title ?? '-' }}
                            </td>

                            <td class="border p-2">
                                {{ $quiz->time_limit_minutes }} mins
                            </td>

                            <td class="border p-2">
                                {{ $quiz->passing_percentage }}%
                            </td>

                            <td class="border p-2">
                                {{ $quiz->max_attempts }}
                            </td>

                            <td class="border p-2">

                                @if($quiz->is_published)

                                    <span class="text-green-600">
                                        Published
                                    </span>

                                @else

                                    <span class="text-red-600">
                                        Draft
                                    </span>

                                @endif

                            </td>

                            <td class="border p-2">

                                <a
                                    href="{{ route(
                                        'quizzes.questions.edit',
                                        $quiz
                                    ) }}"
                                    class="bg-green-600 text-white px-3 py-1 rounded">

                                    Questions

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="8"
                                class="border p-4 text-center">

                                No Quizzes Found

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>