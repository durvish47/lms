<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <h2 class="page-title">{{ $certificate->topic->title }} Certificate</h2>
            <p class="page-subtitle">Certificate details, verification information, and download access.</p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="page-card overflow-hidden p-0">
                <div class="bg-gradient-to-r from-indigo-600 to-cyan-600 p-8 text-white">
                    <div class="text-4xl">🏆</div>
                    <h3 class="mt-4 text-2xl font-semibold">{{ $certificate->topic->title }}</h3>
                    <p class="mt-1 text-sm text-white/80">Certificate Number: {{ $certificate->certificate_number }}</p>
                </div>

                <div class="grid gap-6 p-6 md:grid-cols-2">
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Recipient</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $certificate->user->name }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-slate-500">Issued On</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $certificate->issued_at->format('d M Y, h:i A') }}</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-slate-500">Verification</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">Public verification available</dd>
                    </div>

                    <div>
                        <dt class="text-sm font-medium text-slate-500">Topic</dt>
                        <dd class="mt-1 text-base font-semibold text-slate-900">{{ $certificate->topic->title }}</dd>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('certificates.download', $certificate) }}" class="btn-primary">Download Certificate</a>
                <a href="{{ route('certificates.verify', $certificate->certificate_number) }}" class="btn-secondary">Verify Certificate</a>
                <a href="{{ route('certificates.index') }}" class="btn-secondary">Back to Certificates</a>
            </div>
        </div>
    </div>
</x-app-layout>
