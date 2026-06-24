<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Create Learner
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto bg-white p-6 shadow rounded">

            <form method="POST" action="{{ route('learners.store') }}">
                @csrf

                <div class="mb-4">
                    <label class="block mb-2">Name</label>
                    <input
                        type="text"
                        name="name"
                        class="border rounded w-full p-2"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="block mb-2">Email</label>
                    <input
                        type="email"
                        name="email"
                        class="border rounded w-full p-2"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="block mb-2">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="border rounded w-full p-2"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="block mb-2">Organization</label>

                    <select
                        name="organization_id"
                        class="border rounded w-full p-2"
                        required
                    >
                        @foreach($organizations as $organization)
                            <option value="{{ $organization->id }}">
                                {{ $organization->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded"
                >
                    Create Learner
                </button>
            </form>

        </div>
    </div>
</x-app-layout>