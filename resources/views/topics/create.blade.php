<x-app-layout>

    <x-slot name="header">

        <div>
            <h2 class="text-3xl font-bold text-slate-900">
                Create Topic
            </h2>

            <p class="text-slate-500 mt-1">
                Create a new learning topic or course.
            </p>
        </div>

    </x-slot>

    <div class="py-8">

        <div class="max-w-4xl mx-auto">

            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8">

                <form
                    method="POST"
                    action="{{ route('topics.store') }}"
                    class="space-y-6">

                    @csrf

                    <div>

                        <label
                            class="block text-sm font-semibold text-slate-700 mb-2">

                            Topic Title

                        </label>

                        <input
                            type="text"
                            name="title"
                            value="{{ old('title') }}"
                            class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                            placeholder="Example: Spoken English Basics"
                            required>

                    </div>

                    <div>

                        <label
                            class="block text-sm font-semibold text-slate-700 mb-2">

                            Description

                        </label>

                        <textarea
                            name="description"
                            rows="5"
                            class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
                            placeholder="Describe this topic...">{{ old('description') }}</textarea>

                    </div>

                    <div>

                        <label
                            class="block text-sm font-semibold text-slate-700 mb-2">

                            Organization

                        </label>

                        <select
                            name="organization_id"
                            class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">

                            <option value="">
                                Independent Topic
                            </option>

                            @foreach($organizations as $organization)

                                <option
                                    value="{{ $organization->id }}"
                                    @selected(old('organization_id') == $organization->id)>

                                    {{ $organization->name }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5">

                        <label class="flex items-center gap-3 cursor-pointer">

                            <input
                                type="checkbox"
                                name="allow_self_enrollment"
                                value="1"
                                class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">

                            <div>

                                <div class="font-semibold text-slate-800">
                                    Allow Self Enrollment
                                </div>

                                <div class="text-sm text-slate-500">
                                    Learners can discover and enroll in this topic themselves.
                                </div>

                            </div>

                        </label>

                    </div>

                    <div class="pt-4 flex justify-end gap-3">

                        <a
                            href="{{ route('topics.index') }}"
                            class="px-5 py-3 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50">

                            Cancel

                        </a>

                        <button
                            type="submit"
                            class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">

                            Save Topic

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>