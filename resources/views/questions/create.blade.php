<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Question
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto bg-white p-6 rounded shadow">

            <form method="POST" action="{{ route('questions.store') }}">
                @csrf

                <!-- Question Text -->
                <div class="mb-4">
                    <label class="block font-medium mb-2">
                        Question Text
                    </label>

                    <textarea
                        name="question_text"
                        rows="4"
                        class="border w-full p-2 rounded"
                        required></textarea>
                </div>

                <!-- Question Type -->
                <div class="mb-4">
                    <label class="block font-medium mb-2">
                        Question Type
                    </label>

                    <select
                        id="question_type"
                        name="question_type"
                        class="border w-full p-2 rounded"
                        required>

                        <option value="mcq">MCQ</option>
                        <option value="true_false">True / False</option>
                        <option value="fill_blank">Fill in the Blank</option>
                        <option value="multi_select">Multi Select</option>

                    </select>
                </div>

                <!-- Marks -->
                <div class="mb-4">
                    <label class="block font-medium mb-2">
                        Marks
                    </label>

                    <input
                        type="number"
                        name="marks"
                        value="1"
                        min="1"
                        class="border w-full p-2 rounded"
                        required>
                </div>

                <!-- Difficulty -->
                <div class="mb-4">
                    <label class="block font-medium mb-2">
                        Difficulty Level
                    </label>

                    <select
                        name="difficulty_level"
                        class="border w-full p-2 rounded">

                        <option value="1">Easy</option>
                        <option value="2">Medium</option>
                        <option value="3">Hard</option>

                    </select>
                </div>

                <!-- Skills -->
                <div class="mb-4">
                    <label class="block font-medium mb-2">
                        Skills
                    </label>

                    <div class="grid grid-cols-2 gap-2">

                        @foreach($skills as $skill)

                            <label>
                                <input
                                    type="checkbox"
                                    name="skills[]"
                                    value="{{ $skill->id }}">

                                {{ $skill->name }}
                            </label>

                        @endforeach

                    </div>
                </div>

                <!-- Explanation -->
                <div class="mb-4">
                    <label class="block font-medium mb-2">
                        Explanation
                    </label>

                    <textarea
                        name="explanation"
                        rows="3"
                        class="border w-full p-2 rounded"></textarea>
                </div>

                <!-- Fill Blank Answer -->
                <div
                    id="fill_blank_section"
                    class="mb-4 hidden">

                    <label class="block font-medium mb-2">
                        Correct Answer
                    </label>

                    <input
                        type="text"
                        name="correct_answer_text"
                        class="border w-full p-2 rounded">

                </div>

                <!-- Options Section -->
                <div id="options_section">

                    <h3 class="font-semibold text-lg mb-3">
                        Options
                    </h3>

                    @for($i = 0; $i < 4; $i++)

                        <div class="flex items-center gap-4 mb-3">

                            <input
                                type="text"
                                name="options[]"
                                placeholder="Option {{ $i + 1 }}"
                                class="border flex-1 p-2 rounded">

                            <div class="correct-radio">
                                <input
                                    type="radio"
                                    name="correct_options[]"
                                    value="{{ $i }}">
                                Correct
                            </div>

                            <div
                                class="correct-checkbox hidden">

                                <input
                                    type="checkbox"
                                    name="correct_options[]"
                                    value="{{ $i }}">
                                Correct

                            </div>

                        </div>

                    @endfor

                </div>

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded mt-4">

                    Save Question

                </button>

            </form>

        </div>
    </div>

    <script>

        const questionType =
            document.getElementById('question_type');

        const fillBlankSection =
            document.getElementById('fill_blank_section');

        const optionsSection =
            document.getElementById('options_section');

        const radioButtons =
            document.querySelectorAll('.correct-radio');

        const checkBoxes =
            document.querySelectorAll('.correct-checkbox');

        function updateQuestionType() {

            const type = questionType.value;

            if (type === 'fill_blank') {

                fillBlankSection.classList.remove('hidden');
                optionsSection.classList.add('hidden');

            } else {

                fillBlankSection.classList.add('hidden');
                optionsSection.classList.remove('hidden');

            }

            if (type === 'multi_select') {

                radioButtons.forEach(item => {
                    item.classList.add('hidden');
                });

                checkBoxes.forEach(item => {
                    item.classList.remove('hidden');
                });

            } else {

                radioButtons.forEach(item => {
                    item.classList.remove('hidden');
                });

                checkBoxes.forEach(item => {
                    item.classList.add('hidden');
                });

            }
        }

        updateQuestionType();

        questionType.addEventListener(
            'change',
            updateQuestionType
        );

    </script>

</x-app-layout>