<x-app-layout>
    <x-slot name="header">

        <div class="flex justify-between items-center">

            <h2>Enrollments</h2>

            <a
                href="{{ route('enrollments.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded">
                Create Enrollment
            </a>

        </div>

    </x-slot>

    <div class="py-6">

        <div class="max-w-7xl mx-auto bg-white p-6 shadow rounded">

            <table class="min-w-full border">

                <thead>
                    <tr>
                        <th class="border p-2">Learner</th>
                        <th class="border p-2">Topic</th>
                        <th class="border p-2">Type</th>
                        <th class="border p-2">Status</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($enrollments as $enrollment)

                    <tr>

                        <td class="border p-2">
                            {{ $enrollment->user?->name }}
                        </td>

                        <td class="border p-2">
                            {{ $enrollment->topic?->title }}
                        </td>

                        <td class="border p-2">
                            {{ ucfirst($enrollment->enrollment_type) }}
                        </td>

                        <td class="border p-2">
                            {{ ucfirst($enrollment->status) }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="border p-2 text-center">
                            No Enrollments Found
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>
</x-app-layout>