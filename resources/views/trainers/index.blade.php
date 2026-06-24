<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">
                Trainers
            </h2>

            <a
                href="{{ route('trainers.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded"
            >
                Create Trainer
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto bg-white shadow rounded p-6">

            <table class="min-w-full border">
                <thead>
                    <tr>
                        <th class="border p-2">Name</th>
                        <th class="border p-2">Email</th>
                        <th class="border p-2">Organization</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($trainers as $trainer)

                        <tr>
                            <td class="border p-2">
                                {{ $trainer->name }}
                            </td>

                            <td class="border p-2">
                                {{ $trainer->email }}
                            </td>

                            <td class="border p-2">
                                {{ $trainer->organization?->name }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="border p-2 text-center">
                                No Trainers Found
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>

        </div>
    </div>
</x-app-layout>