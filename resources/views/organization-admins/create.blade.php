<x-app-layout>
    <x-slot name="header">
        <h2>Create Organization Admin</h2>
    </x-slot>

    <div class="p-6">

        <form method="POST"
              action="{{ route('organization-admins.store') }}">

            @csrf

            <div class="mb-4">
                <label>Name</label>
                <input type="text"
                       name="name"
                       class="border w-full p-2">
            </div>

            <div class="mb-4">
                <label>Email</label>
                <input type="email"
                       name="email"
                       class="border w-full p-2">
            </div>

            <div class="mb-4">
                <label>Password</label>
                <input type="password"
                       name="password"
                       class="border w-full p-2">
            </div>

            <div class="mb-4">
                <label>Organization</label>

                <select name="organization_id"
                        class="border w-full p-2">

                    @foreach($organizations as $organization)

                        <option value="{{ $organization->id }}">
                            {{ $organization->name }}
                        </option>

                    @endforeach

                </select>
            </div>

            <button
                class="bg-blue-600 text-white px-4 py-2 rounded">
                Save
            </button>

        </form>

    </div>
</x-app-layout>