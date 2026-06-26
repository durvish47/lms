<x-app-layout>

<x-slot name="header">

<div>

    <h2 class="text-3xl font-bold text-slate-900">
        My Certificates
    </h2>

    <p class="text-slate-500 mt-1">
        Certificates earned from completed courses.
    </p>

</div>

</x-slot>

<div class="py-8">

<div class="max-w-7xl mx-auto space-y-8">

@if($certificates->count())

<div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">

@foreach($certificates as $certificate)

<div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">

    <div class="bg-gradient-to-r from-indigo-600 to-blue-600 p-6 text-white">

        <div class="text-5xl mb-3">
            🏆
        </div>

        <h3 class="text-2xl font-bold">
            {{ $certificate->topic->title }}
        </h3>

    </div>

    <div class="p-6">

        <div class="space-y-3 text-sm">

            <div>

                <span class="text-slate-500">
                    Certificate No
                </span>

                <div class="font-semibold">
                    {{ $certificate->certificate_number }}
                </div>

            </div>

            <div>

                <span class="text-slate-500">
                    Issued On
                </span>

                <div class="font-semibold">
                    {{ $certificate->issued_at->format('d M Y') }}
                </div>

            </div>

        </div>

        <div class="mt-6 flex flex-col gap-3">

            <a
                href="{{ route('certificates.show', $certificate) }}"
                class="block text-center py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700">

                View Certificate

            </a>

            <a
                href="{{ route('certificates.download', $certificate) }}"
                class="block text-center py-3 bg-slate-700 text-white rounded-xl hover:bg-slate-800">

                Download PDF

            </a>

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

<div class="bg-white rounded-3xl border border-slate-200 p-16 text-center">

    <div class="text-7xl mb-4">
        🎓
    </div>

    <h3 class="text-2xl font-bold">
        No Certificates Yet
    </h3>

    <p class="text-slate-500 mt-3">
        Complete a course and pass its assessment to earn certificates.
    </p>

</div>

@endif

</div>

</div>

</x-app-layout>
