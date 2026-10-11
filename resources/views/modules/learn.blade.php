<x-app-layout>

<x-slot name="header">

<div class="bg-gradient-to-r from-indigo-600 via-blue-600 to-cyan-600 rounded-3xl p-8 text-white shadow-xl">

    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center gap-6">

        <div>

            <div class="uppercase tracking-wider text-indigo-100 text-sm font-semibold">
                Learning Module
            </div>

            <h1 class="text-4xl font-bold mt-2">
                {{ $module->title }}
            </h1>

            <p class="text-indigo-100 mt-3">
                {{ $topic->title }}
            </p>

        </div>

        <div class="flex flex-col gap-3">

            <span class="px-4 py-2 bg-white/20 rounded-full text-sm font-semibold text-center">
                {{ strtoupper($module->content_type) }}
            </span>

            <a
                href="{{ route('study-ai.index', ['topic_id' => $topic->id]) }}"
                class="inline-flex items-center justify-center rounded-2xl bg-white px-5 py-3 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-50">

                Study with AI

            </a>

        </div>

    </div>

</div>

</x-slot>

<div class="py-8">

<div class="max-w-7xl mx-auto">

<div class="grid lg:grid-cols-4 gap-8">

    {{-- Sidebar --}}
    <div class="lg:col-span-1">

        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm sticky top-6 overflow-hidden">

            <div class="p-5 border-b">

                <h3 class="font-bold text-xl">
                    Course Content
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    {{ $topic->title }}
                </p>

            </div>

            <div class="p-4 max-h-[700px] overflow-y-auto">

                @foreach($topic->chapters->sortBy('sort_order') as $chapter)

                    <div class="mb-6">

                        <h4 class="font-semibold text-slate-800 mb-3">
                            {{ $chapter->title }}
                        </h4>

                        @foreach($chapter->modules->sortBy('sort_order') as $chapterModule)

                            @if(in_array($chapterModule->id, $accessibleModules))

                                <a
                                    href="{{ route('modules.learn', $chapterModule) }}"
                                    class="flex items-center justify-between p-3 rounded-xl mb-2 transition
                                    {{ $chapterModule->id == $module->id
                                        ? 'bg-indigo-100 text-indigo-700 border border-indigo-200'
                                        : 'hover:bg-slate-100'
                                    }}">

                            @else

                                <div
                                    class="flex items-center justify-between p-3 rounded-xl mb-2 opacity-50 bg-slate-100 cursor-not-allowed">

                            @endif

                                <div class="flex items-center gap-3">

                                    <span
                                        class="w-7 h-7 rounded-full bg-slate-200 flex items-center justify-center text-xs font-bold">

                                        {{ $chapterModule->sort_order }}

                                    </span>

                                    <span class="text-sm">
                                        {{ $chapterModule->title }}
                                    </span>

                                </div>

                                <div>

                                    @if(in_array($chapterModule->id, $completedModules))

                                        ✅

                                    @elseif(!in_array($chapterModule->id, $accessibleModules))

                                        🔒

                                    @endif

                                </div>

                            @if(in_array($chapterModule->id, $accessibleModules))

                                </a>

                            @else

                                </div>

                            @endif

                        @endforeach

                    </div>

                @endforeach

            </div>

        </div>

    </div>

    {{-- Main Content --}}
    <div class="lg:col-span-3 space-y-6">

        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-8">

            <div class="mb-6">

                <span
                    class="inline-flex px-4 py-2 bg-indigo-100 text-indigo-700 rounded-full text-sm font-semibold">

                    {{ strtoupper($module->content_type) }}

                </span>

            </div>

            <h1 class="text-4xl font-bold text-slate-900 mb-8">
                {{ $module->title }}
            </h1>

            {{-- Video --}}
            @if($module->content_type === 'video' && $module->content_url)

                <div class="aspect-video rounded-2xl overflow-hidden mb-8">

                    <iframe
                        src="{{ $videoEmbedUrl ?? $module->content_url }}"
                        class="w-full h-full"
                        title="{{ $module->title }} video lesson"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen>
                    </iframe>

                </div>

            {{-- PDF --}}
            @elseif($module->content_type === 'pdf' && $module->content_url)

                <iframe
                    src="{{ $module->content_url }}"
                    class="w-full h-[700px] border rounded-2xl mb-8">
                </iframe>

            {{-- External Link --}}
            @elseif($module->content_type === 'link' && $module->content_url)

                <a
                    href="{{ $module->content_url }}"
                    target="_blank"
                    class="inline-flex px-5 py-3 bg-blue-600 text-white rounded-xl mb-8 hover:bg-blue-700">

                    Open Resource

                </a>

            @endif

            @php($moduleContent = trim((string) $module->content))
            <div class="module-content">

                @if($moduleContent === '')
                    <p>No content provided.</p>
                @elseif($moduleContent === strip_tags($moduleContent))
                    {!! nl2br(e($moduleContent)) !!}
                @else
                    {!! $moduleContent !!}
                @endif

            </div>

        </div>

        {{-- Navigation --}}
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">

            <div class="flex flex-col md:flex-row justify-between gap-4">

                <div>

                    @if($previousModule)

                        <a
                            href="{{ route('modules.learn', $previousModule) }}"
                            class="inline-flex px-5 py-3 bg-slate-200 rounded-xl hover:bg-slate-300">

                            ← Previous Lesson

                        </a>

                    @endif

                </div>

                <div class="flex flex-wrap gap-3">

                    @if(!in_array($module->id, $completedModules))

                        <form
                            method="POST"
                            action="{{ route('modules.complete', $module) }}">

                            @csrf

                            <button
                                type="submit"
                                class="px-6 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700">

                                ✓ Mark Complete

                            </button>

                        </form>

                    @else

                        <div
                            class="px-6 py-3 bg-green-100 text-green-700 rounded-xl font-semibold">

                            Completed ✓

                        </div>

                    @endif

                    @if($nextModule)

                        <a
                            href="{{ route('modules.learn', $nextModule) }}"
                            class="inline-flex px-5 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700">

                            Next Lesson →

                        </a>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

</div>

</div>

</x-app-layout>
