<x-app-layout>
    <x-slot name="header">

        <div class="flex justify-between">

            <h2>Skills</h2>

            <a
                href="{{ route('skills.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded">
                Create Skill
            </a>

        </div>

    </x-slot>

    <div class="py-6">

        <div class="max-w-7xl mx-auto bg-white p-6 shadow rounded">

            <table class="min-w-full border">

                <thead>
                    <tr>
                        <th class="border p-2">Name</th>
                        <th class="border p-2">Description</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($skills as $skill)

                    <tr>

                        <td class="border p-2">
                            {{ $skill->name }}
                        </td>

                        <td class="border p-2">
                            {{ $skill->description }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="2" class="border p-2 text-center">
                            No Skills Found
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>
</x-app-layout>