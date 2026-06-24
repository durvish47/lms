<x-app-layout>
<x-slot name="header">

    <div class="flex justify-between items-center">

        <div>

            <h2 class="text-3xl font-bold text-slate-900">
                Learning Modules
            </h2>

            <p class="text-slate-500 mt-1">
                Manage lessons, videos, PDFs and learning resources.
            </p>

        </div>

        <a
            href="{{ route('modules.create') }}"
            class="px-5 py-3 bg-blue-600 text-white rounded-xl font-medium hover:bg-blue-700 transition">

            + Create Module

        </a>

    </div>

</x-slot>

<div class="py-8">

    <div class="max-w-7xl mx-auto">

        @if($modules->count())

            <div
                class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach($modules as $module)

                    <div
                        class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-lg transition p-6">

                        <div
                            class="flex justify-between items-start mb-4">

                            <span
                                class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">

                                {{ strtoupper($module->content_type) }}

                            </span>

                            @if($module->is_published)

                                <span
                                    class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">

                                    Published

                                </span>

                            @else

                                <span
                                    class="px-3 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-700">

                                    Draft

                                </span>

                            @endif

                        </div>

                        <h3
                            class="text-xl font-bold text-slate-900 mb-2">

                            {{ $module->title }}

                        </h3>

                        <p
                            class="text-sm text-slate-500 mb-4">

                            {{ $module->chapter?->title }}

                        </p>

                        <div
                            class="border-t pt-4">

                            <div
                                class="text-sm text-slate-600">

                                Sort Order:
                                <span class="font-semibold">
                                    {{ $module->sort_order }}
                                </span>
                            </div>

                        </div>

                        <div
                            class="flex gap-2 mt-6">

                            <a
                                href="{{ route('modules.learn', $module) }}"
                                class="flex-1 text-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">

                                Open

                            </a>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div
                class="bg-white rounded-2xl shadow-sm border border-slate-200 p-16 text-center">

                <div
                    class="text-6xl mb-4">

                    📚

                </div>

                <h3
                    class="text-2xl font-bold text-slate-900">

                    No Modules Found

                </h3>

                <p
                    class="text-slate-500 mt-2 mb-6">

                    Create your first learning module to get started.

                </p>

                <a
                    href="{{ route('modules.create') }}"
                    class="inline-block px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700">

                    Create First Module

                </a>

            </div>

        @endif

    </div>

</div>
</x-app-layout>
