<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Organization Admins
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto">

            <a href="{{ route('organization-admins.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded">
                Create Admin
            </a>

            <div class="mt-6 bg-white shadow rounded p-6">

                <table class="min-w-full border">
                    <thead>
                        <tr>
                            <th class="border p-2">Name</th>
                            <th class="border p-2">Email</th>
                            <th class="border p-2">Organization</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($admins as $admin)

                            <tr>
                                <td class="border p-2">
                                    {{ $admin->name }}
                                </td>

                                <td class="border p-2">
                                    {{ $admin->email }}
                                </td>

                                <td class="border p-2">
                                    {{ $admin->organization?->name ?? 'N/A' }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="3" class="border p-2 text-center">
                                    No admins found
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

        </div>
    </div>
</x-app-layout>