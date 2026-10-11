<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-slate-900">AI Study Chat</h2>
                <p class="mt-1 text-sm text-slate-500">Ask questions only about the topic you select from your enrolled courses.</p>
            </div>

            <div class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Live study mode
            </div>
        </div>
    </x-slot>

    <div
        class="py-6"
        x-data="studyAiChat({
            indexUrl: @js(route('study-ai.index')),
            storeUrl: @js(route('study-ai.store')),
            clearUrl: @js(route('study-ai.clear')),
            initialTopics: @js($topics),
            initialTopic: @js($topic),
            initialMessages: @js($messages),
        })"
        x-init="init()"
    >
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if(empty($topics))
                <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center shadow-sm">
                    <h3 class="text-lg font-semibold text-slate-900">No enrolled topics yet</h3>
                    <p class="mt-2 text-sm text-slate-500">Enroll in a course first to unlock the AI study assistant.</p>
                    <a href="{{ route('courses.index') }}" class="mt-5 inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Browse Courses</a>
                </div>
            @else
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                        <div class="min-w-0 flex-1">
                            <label for="study-ai-topic" class="block text-sm font-medium text-slate-700">Select enrolled topic</label>
                            <select
                                id="study-ai-topic"
                                x-model="selectedTopicId"
                                @change="loadTopic()"
                                class="mt-1 md:max-w-xl"
                                :disabled="loadingTopic"
                            >
                                <template x-for="topicOption in topics" :key="topicOption.id">
                                    <option :value="String(topicOption.id)" x-text="topicOption.title"></option>
                                </template>
                            </select>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-3 py-1.5 text-xs font-semibold text-slate-600">
                                <span class="h-2 w-2 rounded-full bg-indigo-500 animate-pulse"></span>
                                <span x-text="loadingTopic ? 'Loading topic' : 'Topic ready'"></span>
                            </div>
                            <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700" x-text="`${messages.length} messages`"></span>
                            <button
                                type="button"
                                class="inline-flex items-center justify-center rounded-full border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-100 disabled:cursor-not-allowed disabled:opacity-60"
                                @click="clearChat()"
                                :disabled="loadingTopic || submitting || !messages.length"
                            >
                                Clear chat
                            </button>
                        </div>
                    </div>
                </div>

                <template x-if="topic">
                    <div class="grid gap-6 lg:grid-cols-[minmax(0,1.4fr)_minmax(0,0.8fr)]">
                        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                            <div class="border-b border-slate-200 p-5">
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <h3 class="text-lg font-semibold text-slate-900" x-text="topic.title"></h3>
                                        <p class="mt-1 text-sm text-slate-500">Your current AI study scope.</p>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            <span class="mr-2 inline-block h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                            Active
                                        </span>
                                        <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700" x-text="`${messages.length} messages`"></span>
                                    </div>
                                </div>
                                <p class="mt-4 text-sm leading-6 text-slate-600" x-show="topic.description" x-text="topic.description"></p>
                            </div>

                            <div class="max-h-[58vh] space-y-4 overflow-y-auto p-5" x-ref="messages">
                                <template x-for="message in messages" :key="message.id">
                                    <div class="flex" :class="message.role === 'user' ? 'justify-end' : 'justify-start'">
                                        <div
                                            class="max-w-3xl rounded-2xl border px-4 py-3 shadow-sm chat-message-enter"
                                            :class="message.role === 'user'
                                                ? 'border-indigo-200 bg-indigo-50'
                                                : 'border-slate-200 bg-slate-50'"
                                        >
                                            <div class="flex items-center justify-between gap-4">
                                                <div class="text-xs font-semibold uppercase tracking-wide text-slate-500" x-text="message.role === 'user' ? 'You' : 'AI Tutor'"></div>
                                                <div class="text-xs text-slate-500" x-text="message.created_label ?? 'Just now'"></div>
                                            </div>

                                            <div class="chat-prose mt-3 text-sm leading-6 text-slate-700" x-html="message.rendered_body || ''"></div>
                                        </div>
                                    </div>
                                </template>

                                <div
                                    x-show="thinking"
                                    x-cloak
                                    class="flex justify-start"
                                >
                                    <div class="max-w-3xl rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 shadow-sm chat-message-enter">
                                        <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">AI Tutor</div>
                                        <div class="mt-3 flex items-center gap-2 text-sm text-slate-500">
                                            <span class="chat-thinking-dot"></span>
                                            <span class="chat-thinking-dot"></span>
                                            <span class="chat-thinking-dot"></span>
                                            <span class="ml-2">Thinking through your study question...</span>
                                        </div>
                                    </div>
                                </div>

                                <div
                                    x-show="!messages.length && !thinking"
                                    x-cloak
                                    class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-10 text-center text-sm text-slate-500"
                                >
                                    Start by asking for a summary, example, or practice question from this topic.
                                </div>
                            </div>

                            <div class="border-t border-slate-200 p-5">
                                <form @submit.prevent="sendQuestion()" class="space-y-4">
                                    <div>
                                        <label for="study-ai-message" class="block text-sm font-medium text-slate-700">Your question</label>
                                        <textarea
                                            id="study-ai-message"
                                            x-model="question"
                                            rows="4"
                                            class="mt-1 w-full rounded-xl border-slate-300 bg-white"
                                            placeholder="Ask about this enrolled topic only..."
                                        ></textarea>
                                    </div>

                                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                        <div class="space-y-2 text-xs text-slate-500">
                                            <p>The assistant refuses anything outside your enrolled topic scope.</p>
                                            <div
                                                x-show="error"
                                                x-cloak
                                                class="inline-flex max-w-full items-center gap-2 rounded-full border border-rose-200 bg-rose-50 px-3 py-1.5 font-semibold text-rose-700 shadow-sm"
                                            >
                                                <span class="h-2 w-2 rounded-full bg-rose-500"></span>
                                                <span x-text="error"></span>
                                            </div>
                                        </div>
                                        <button
                                            type="submit"
                                            class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 disabled:cursor-not-allowed disabled:opacity-60"
                                            :disabled="submitting || loadingTopic || !question.trim()"
                                        >
                                            <span x-show="!thinking">Ask AI Tutor</span>
                                            <span x-show="thinking" x-cloak>Thinking...</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                <h3 class="text-lg font-semibold text-slate-900">Allowed Scope</h3>
                                <p class="mt-2 text-sm text-slate-500">The AI is restricted to this topic and its learning materials.</p>
                                <div class="mt-4 space-y-2 text-sm text-slate-700">
                                    <div><span class="font-semibold text-slate-900">Topic:</span> <span x-text="topic.title"></span></div>
                                    <div><span class="font-semibold text-slate-900">Chapters:</span> <span x-text="topic.chapter_count"></span></div>
                                    <div>
                                        <span class="font-semibold text-slate-900">Modules:</span>
                                        <span x-text="topic.module_count"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                                <h3 class="text-lg font-semibold text-slate-900">Study Prompt Ideas</h3>
                                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                                    <li>- Explain a chapter in simple language</li>
                                    <li>- Give me practice questions from this topic</li>
                                    <li>- Summarize the key concepts</li>
                                    <li>- Show me an example problem and solution</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </template>

                <div x-show="!topic" x-cloak class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                    Choose a topic to begin chatting.
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
