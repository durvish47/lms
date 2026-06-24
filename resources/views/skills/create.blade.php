<x-app-layout>
    <x-slot name="header">
        <h2>Create Skill</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto bg-white p-6 shadow rounded">

            <form method="POST" action="{{ route('skills.store') }}">
                @csrf

                <div class="mb-4">
                    <label>Name</label>

                    <input
                        type="text"
                        name="name"
                        class="border w-full p-2">
                </div>

                <div class="mb-4">
                    <label>Description</label>

                    <textarea
                        name="description"
                        class="border w-full p-2"></textarea>
                </div>

                <button
                    class="bg-blue-600 text-white px-4 py-2 rounded">
                    Save Skill
                </button>

            </form>

        </div>
    </div>
</x-app-layout>