<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">Group Chats</h2>
                <p class="mt-1 text-sm text-slate-500">Talk with the trainers and learners in your groups. Organization admins can view every conversation in their organization.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
                <form method="GET" class="mb-5 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-2 {{ auth()->user()->isSuperAdmin() ? 'lg:grid-cols-4' : 'lg:grid-cols-3' }}">
                    <label class="sr-only" for="chat-search">Search groups</label>
                    <input id="chat-search" name="search" value="{{ request('search') }}" placeholder="Search group chats" class="rounded-xl border-slate-300">
                    @if(auth()->user()->isSuperAdmin())
                        <label class="sr-only" for="chat-organization">Organization</label>
                        <select id="chat-organization" name="organization_id" class="rounded-xl border-slate-300" onchange="this.form.submit()">
                            <option value="">All organizations</option>
                            @foreach($organizations as $organization)
                                <option value="{{ $organization->id }}" @selected((string) request('organization_id') === (string) $organization->id)>{{ $organization->name }}</option>
                            @endforeach
                        </select>
                    @endif
                    <label class="sr-only" for="chat-group">Group</label>
                    <select id="chat-group" name="group_id" class="rounded-xl border-slate-300">
                        <option value="">All groups</option>
                        @foreach($filterGroups as $filterGroup)
                            <option value="{{ $filterGroup->id }}" @selected((string) request('group_id') === (string) $filterGroup->id)>{{ $filterGroup->name }}</option>
                        @endforeach
                    </select>
                    <div class="flex gap-2">
                        <button type="submit" class="rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
                        <a href="{{ route('chats.index') }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700">Reset</a>
                    </div>
                </form>
            @endif
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @forelse($groups as $group)
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-semibold text-slate-900">{{ $group->name }}</h3>
                                <p class="mt-1 text-sm text-slate-500">{{ $group->organization?->name ?? 'Organization' }}</p>
                            </div>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $group->messages_count }} messages</span>
                        </div>

                        <div class="mt-4 rounded-2xl bg-slate-50 p-4">
                            @if($group->latestMessage)
                                <div class="text-sm font-semibold text-slate-900">{{ $group->latestMessage->sender?->name ?? 'System' }}</div>
                                <p class="mt-2 text-sm text-slate-600">
                                    {{ $group->latestMessage->body ? \Illuminate\Support\Str::limit($group->latestMessage->body, 120) : '' }}
                                    @if($group->latestMessage->attachment_original_name)
                                        {{ $group->latestMessage->body ? ' ' : '' }}[Attachment] {{ $group->latestMessage->attachment_original_name }}
                                    @endif
                                </p>
                                <p class="mt-2 text-xs text-slate-500">{{ optional($group->latestMessage->created_at)->format('d M Y, h:i A') }}</p>
                            @else
                                <p class="text-sm text-slate-500">No messages yet. Start the conversation.</p>
                            @endif
                        </div>

                        <div class="mt-6 flex justify-end">
                            <a href="{{ route('chats.show', $group) }}" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Open Chat</a>
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500 md:col-span-2 xl:col-span-3">
                        No accessible group chats found.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
