<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Organization
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto">

            <form method="POST" action="{{ route('organizations.store') }}">
                @csrf

                <div class="mb-4">
                    <label>Name</label>
                    <input type="text"
                           name="name"
                           class="border rounded w-full p-2">
                </div>

                <div class="mb-4">
                    <label>Slug</label>
                    <input type="text"
                           name="slug"
                           class="border rounded w-full p-2">
                </div>

                <div class="mb-4">
                    <label>Email</label>
                    <input type="email"
                           name="email"
                           class="border rounded w-full p-2">
                </div>

                <div class="mb-4">
                    <label>Phone</label>
                    <input type="text"
                           name="phone"
                           class="border rounded w-full p-2">
                </div>

                <button
                    class="bg-green-600 text-white px-4 py-2 rounded">
                    Save
                </button>
            </form>

        </div>
    </div>
</x-app-layout>