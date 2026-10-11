<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">{{ $group->name }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $group->organization?->name ?? 'Organization' }}</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('chats.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Back to Chats</a>
                <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                    <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Live group chat
                </span>
            </div>
        </div>
    </x-slot>

    <div
        class="py-6"
        x-data="groupChatState({
            initialMessages: @js($messages),
            messagesUrl: @js(route('chats.show', $group)),
            sendUrl: @js(route('chats.store', $group)),
            currentUserId: {{ auth()->id() }},
        })"
        x-init="init()"
    >
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                        {{ $group->trainers->count() }} trainers
                    </span>
                    <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                        {{ $group->learners->count() }} learners
                    </span>
                    <span class="inline-flex rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">
                        Messages update live without reloading
                    </span>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="max-h-[60vh] space-y-4 overflow-y-auto p-5" x-ref="messages">
                    <template x-for="message in messages" :key="message.id">
                        <div class="flex chat-message-enter" :class="Number(message.sender_id) === currentUserId ? 'justify-end' : 'justify-start'">
                            <div
                                class="max-w-2xl rounded-2xl border px-4 py-3 shadow-sm"
                                :class="Number(message.sender_id) === currentUserId ? 'border-indigo-200 bg-indigo-50' : 'border-slate-200 bg-slate-50'"
                            >
                                <div class="flex items-center justify-between gap-4">
                                    <div class="text-sm font-semibold text-slate-900" x-text="message.sender_name || 'System'"></div>
                                    <div class="text-xs text-slate-500" x-text="message.created_label || 'Just now'"></div>
                                </div>

                                <div
                                    x-show="message.rendered_body"
                                    class="chat-prose mt-2 text-sm leading-6 text-slate-700"
                                    x-html="message.rendered_body"
                                ></div>

                                <div
                                    x-show="message.attachment_url"
                                    class="mt-3 rounded-xl border border-slate-200 bg-white p-3"
                                    x-cloak
                                >
                                    <template x-if="message.is_image">
                                        <img
                                            :src="message.attachment_url"
                                            :alt="message.attachment_original_name || 'Attachment'"
                                            class="max-h-80 w-full rounded-lg object-cover"
                                        >
                                    </template>
                                    <template x-if="!message.is_image">
                                        <div>
                                            <div class="text-sm font-semibold text-slate-900" x-text="message.attachment_original_name || 'Attachment'"></div>
                                            <div class="mt-1 text-xs text-slate-500" x-text="message.attachment_original_name ? message.attachment_original_name.split('.').pop().toUpperCase() : 'FILE'"></div>
                                            <a
                                                :href="message.attachment_url"
                                                target="_blank"
                                                rel="noopener"
                                                class="mt-3 inline-flex rounded-xl bg-slate-900 px-3 py-2 text-sm font-semibold text-white"
                                            >
                                                Open PDF
                                            </a>
                                        </div>
                                    </template>
                                </div>

                                <div
                                    x-show="message.pending"
                                    x-cloak
                                    class="mt-3 inline-flex items-center gap-2 rounded-full bg-white px-3 py-1 text-xs font-semibold text-slate-500"
                                >
                                    <span class="chat-thinking-dot"></span>
                                    Sending...
                                </div>
                            </div>
                        </div>
                    </template>

                    <div
                        x-show="refreshing"
                        x-cloak
                        class="flex justify-center py-2 text-xs font-semibold uppercase tracking-wide text-slate-400"
                    >
                        Checking for new messages...
                    </div>

                    <div
                        x-show="!messages.length"
                        x-cloak
                        class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-10 text-center text-sm text-slate-500"
                    >
                        No messages yet. Start the conversation for this group.
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <form x-ref="form" @submit.prevent="sendMessage()" enctype="multipart/form-data" class="space-y-4">
                    <div>
                        <label for="chat-body" class="block text-sm font-medium text-slate-700">Message</label>
                        <textarea
                            id="chat-body"
                            name="body"
                            x-model="draft"
                            rows="4"
                            class="mt-1 w-full rounded-xl border-slate-300 bg-white"
                            placeholder="Write a message to your group..."
                        ></textarea>
                    </div>

                    <div>
                        <label for="chat-attachment" class="block text-sm font-medium text-slate-700">PDF or Image</label>
                        <input
                            id="chat-attachment"
                            type="file"
                            name="attachment"
                            accept=".pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp"
                            class="mt-1 w-full rounded-xl border-slate-300 bg-white"
                            x-ref="attachment"
                        >
                        <p class="mt-2 text-xs text-slate-500">Text, PDFs, and images are scanned before posting. Suspicious content is blocked.</p>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-xs text-slate-500">
                            Messages are visible to group members and organization admins.
                            <span x-show="error" x-cloak class="ml-2 font-semibold text-rose-600" x-text="error"></span>
                        </p>
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 disabled:cursor-not-allowed disabled:opacity-60" :disabled="sending || (!draft.trim() && !$refs.attachment?.files?.length)">
                            <span x-show="!sending">Send Message</span>
                            <span x-show="sending" x-cloak>Sending...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
