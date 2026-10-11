<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="text-2xl font-semibold text-slate-900">Edit Topic</h2>
            <p class="text-sm text-slate-500">Update the topic details without changing its tenant scope.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl space-y-4 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form method="POST" action="{{ route('topics.update', $topic) }}" class="space-y-5">
                    @csrf
                    @method('PATCH')

                    <div class="space-y-2">
                        <label for="title" class="text-sm font-medium text-slate-700">Title</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $topic->title) }}" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5" required>
                    </div>

                    <div class="space-y-2">
                        <label for="description" class="text-sm font-medium text-slate-700">Description</label>
                        <textarea id="description" name="description" rows="5" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5">{{ old('description', $topic->description) }}</textarea>
                    </div>

                    <div class="space-y-2">
                        <label for="organization_id" class="text-sm font-medium text-slate-700">Organization</label>
                        <select id="organization_id" name="organization_id" class="block w-full rounded-xl border border-slate-300 px-4 py-2.5">
                            <option value="">Independent Topic</option>
                            @foreach($organizations as $organization)
                                <option value="{{ $organization->id }}" @selected(old('organization_id', $topic->organization_id) == $organization->id)>{{ $organization->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <label class="flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                        <input type="checkbox" name="allow_self_enrollment" value="1" class="rounded border-slate-300 text-indigo-600" @checked(old('allow_self_enrollment', $topic->allow_self_enrollment))>
                        <span class="text-sm font-medium text-slate-700">Allow self enrollment</span>
                    </label>

                    <div class="space-y-2">
                        <x-searchable-single-select
                            name="final_assessment_quiz_id"
                            label="Final Assessment Quiz"
                            placeholder="Assign a topic-level final assessment"
                            :selected="old('final_assessment_quiz_id', $topic->final_assessment_quiz_id)"
                            :options="$finalAssessmentQuizOptions"
                        />
                        <p class="text-xs text-slate-500">Choose the quiz learners should take after completing this topic. Only topic-level quizzes are shown.</p>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('topics.show', $topic) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Cancel</a>
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Update Topic</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
