<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="page-title">My Certificates</h2>
            <p class="page-subtitle">Certificates earned from completed courses.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <form method="GET" class="mb-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-3">
                <label for="certificates-search" class="sr-only">Search certificates</label>
                <input id="certificates-search" type="text" name="search" value="{{ request('search') }}" placeholder="Search by certificate number or topic" class="rounded-xl border-slate-300 md:col-span-2">
                <div class="flex gap-2 md:col-span-1">
                    <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Search</button>
                    <a href="{{ route('certificates.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700">Reset</a>
                </div>
            </form>

            @if($certificates->count())
                <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach($certificates as $certificate)
                        <div class="page-card overflow-hidden p-0">
                            <div class="bg-gradient-to-r from-indigo-600 to-cyan-600 p-6 text-white">
                                <div class="text-3xl font-semibold">🏆</div>
                                <h3 class="mt-4 text-xl font-semibold">{{ $certificate->topic->title }}</h3>
                            </div>

                            <div class="space-y-4 p-6">
                                <div class="space-y-3 text-sm">
                                    <div>
                                        <span class="text-slate-500">Certificate No</span>
                                        <div class="font-semibold text-slate-900">{{ $certificate->certificate_number }}</div>
                                    </div>

                                    <div>
                                        <span class="text-slate-500">Issued On</span>
                                        <div class="font-semibold text-slate-900">{{ $certificate->issued_at->format('d M Y') }}</div>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-3">
                                    <a href="{{ route('certificates.show', $certificate) }}" class="btn-primary w-full">View Certificate</a>
                                    <a href="{{ route('certificates.download', $certificate) }}" class="btn-secondary w-full">Download PDF</a>
                                    <a href="{{ route('certificates.verify', $certificate->certificate_number) }}" class="btn-secondary w-full">Verify Certificate</a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($certificates->hasPages())
                    <div class="mt-8">
                        {{ $certificates->links() }}
                    </div>
                @endif
            @else
                <div class="page-card py-16 text-center">
                    <div class="text-5xl">🎓</div>
                    <h3 class="mt-4 text-2xl font-semibold text-slate-900">No Certificates Yet</h3>
                    <p class="mt-2 text-sm text-slate-500">Complete a course and pass its assessment to earn certificates.</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
