<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Question Bank</h2>
                <p class="mt-1 text-sm text-slate-500">Manage questions and activation state.</p>
            </div>

            <a href="{{ route('questions.create') }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Create Question</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:px-6 lg:px-8">
            <form method="GET" class="grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-5">
                <label for="questions-search" class="sr-only">Search questions</label>
                <input id="questions-search" type="text" name="search" value="{{ request('search') }}" placeholder="Search questions" class="rounded-xl border-slate-300">
                <label for="questions-type" class="sr-only">Question type</label>
                <select id="questions-type" name="question_type" class="rounded-xl border-slate-300">
                    <option value="">All Types</option>
                    <option value="mcq" @selected(request('question_type') === 'mcq')>MCQ</option>
                    <option value="true_false" @selected(request('question_type') === 'true_false')>True / False</option>
                    <option value="fill_blank" @selected(request('question_type') === 'fill_blank')>Fill in the Blank</option>
                    <option value="multi_select" @selected(request('question_type') === 'multi_select')>Multi Select</option>
                </select>
                <label for="questions-difficulty" class="sr-only">Difficulty level</label>
                <select id="questions-difficulty" name="difficulty_level" class="rounded-xl border-slate-300">
                    <option value="">All Difficulty Levels</option>
                    <option value="1" @selected(request('difficulty_level') === '1')>1</option>
                    <option value="2" @selected(request('difficulty_level') === '2')>2</option>
                    <option value="3" @selected(request('difficulty_level') === '3')>3</option>
                </select>
                <label for="questions-status" class="sr-only">Question status</label>
                <select id="questions-status" name="status" class="rounded-xl border-slate-300">
                    <option value="">All Statuses</option>
                    <option value="active" @selected(request('status') === 'active')>Active</option>
                    <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
                    <a href="{{ route('questions.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700">Reset Filters</a>
                </div>
                <div class="md:col-span-5 grid gap-3 md:grid-cols-2">
                    @if(auth()->user()->isSuperAdmin())
                        <label for="questions-organization" class="sr-only">Organization</label>
                        <select id="questions-organization" name="organization_id" class="rounded-xl border-slate-300">
                            <option value="">All Organizations</option>
                            @foreach($organizations as $organization)
                                <option value="{{ $organization->id }}" @selected((string) request('organization_id') === (string) $organization->id)>{{ $organization->name }}</option>
                            @endforeach
                        </select>
                    @endif
                    <label for="questions-skill" class="sr-only">Skill</label>
                    <select id="questions-skill" name="skill_id" class="rounded-xl border-slate-300">
                        <option value="">All Skills</option>
                        @foreach($skills as $skill)
                            <option value="{{ $skill->id }}" @selected((string) request('skill_id') === (string) $skill->id)>{{ $skill->name }}</option>
                        @endforeach
                    </select>
                </div>
            </form>

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse($questions as $question)
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-sm text-slate-500">{{ $question->question_code }}</p>
                                <h3 class="mt-1 text-lg font-semibold text-slate-900">{{ \Illuminate\Support\Str::limit($question->question_text, 70) }}</h3>
                            </div>
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $question->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $question->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>

                        <div class="mt-4 flex flex-wrap gap-2">
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ strtoupper($question->question_type) }}</span>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $question->marks }} marks</span>
                        </div>

                        <div class="mt-6 flex flex-wrap gap-2">
                            <a href="{{ route('questions.show', $question) }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">View</a>
                            <a href="{{ route('questions.edit', $question) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">Edit</a>
                            <form method="POST" action="{{ route('questions.status', $question) }}" onsubmit="return confirm('Change this question status?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center justify-center rounded-xl {{ $question->is_active ? 'border border-amber-300 bg-amber-50 text-amber-800' : 'bg-emerald-600 text-white' }} px-3 py-2 text-sm font-semibold shadow-sm transition {{ $question->is_active ? 'hover:bg-amber-100' : 'hover:bg-emerald-500' }}">
                                    {{ $question->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-slate-200 bg-white p-16 text-center shadow-sm md:col-span-2 xl:col-span-3">
                        <p class="text-base font-medium text-slate-900">No questions found.</p>
                    </div>
                @endforelse
            </div>

            @if($questions->hasPages())
                <div class="mt-8">
                    {{ $questions->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
