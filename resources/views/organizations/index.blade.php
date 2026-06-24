<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Organizations
    </h2>

    <a href="{{ route('organizations.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded">
        Create Organization
    </a>
</div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">

                <table class="min-w-full border">
                    <thead>
                        <tr>
                            <th class="border px-4 py-2">Name</th>
                            <th class="border px-4 py-2">Slug</th>
                            <th class="border px-4 py-2">Email</th>
                            <th class="border px-4 py-2">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($organizations as $organization)
                            <tr>
                                <td class="border px-4 py-2">
                                    {{ $organization->name }}
                                </td>

                                <td class="border px-4 py-2">
                                    {{ $organization->slug }}
                                </td>

                                <td class="border px-4 py-2">
                                    {{ $organization->email }}
                                </td>

                                <td class="border px-4 py-2">
                                    {{ $organization->status }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $organizations->links() }}
                </div>

            </div>

        </div>
    </div>
</x-app-layout>