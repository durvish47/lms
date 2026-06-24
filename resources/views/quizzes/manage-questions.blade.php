<x-app-layout>

    <x-slot name="header">

        <div class="flex justify-between items-center">

            <h2>
                Manage Questions
            </h2>

            <a
                href="{{ route('quizzes.index') }}"
                class="bg-gray-600 text-white px-4 py-2 rounded">

                Back

            </a>

        </div>

    </x-slot>

    <div class="py-6">

        <div class="max-w-7xl mx-auto bg-white p-6 rounded shadow">

            <h3 class="text-lg font-bold mb-4">
                {{ $quiz->title }}
            </h3>

            <form
                method="POST"
                action="{{ route(
                    'quizzes.questions.update',
                    $quiz
                ) }}">

                @csrf

                <table class="min-w-full border">

                    <thead>

                        <tr>

                            <th class="border p-2">
                                Select
                            </th>

                            <th class="border p-2">
                                Question
                            </th>

                            <th class="border p-2">
                                Type
                            </th>

                            <th class="border p-2">
                                Marks
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($questions as $question)

                            <tr>

                                <td class="border p-2 text-center">

                                    <input
                                        type="checkbox"
                                        name="question_ids[]"
                                        value="{{ $question->id }}"

                                        {{ in_array(
                                            $question->id,
                                            $selectedQuestions
                                        ) ? 'checked' : '' }}>

                                </td>

                                <td class="border p-2">

                                    {{ $question->question_text }}

                                </td>

                                <td class="border p-2">

                                    {{ $question->question_type }}

                                </td>

                                <td class="border p-2">

                                    {{ $question->marks }}

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

                <div class="mt-6">

                    <button
                        type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded">

                        Save Questions

                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>