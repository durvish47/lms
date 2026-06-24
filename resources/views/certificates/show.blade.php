<x-app-layout>

<div class="py-10">

<div class="max-w-5xl mx-auto">

<div class="bg-white rounded-3xl shadow-xl border overflow-hidden">

    <div
        class="bg-gradient-to-r from-indigo-600 via-blue-600 to-cyan-600 p-10 text-center text-white">

        <div class="text-7xl">
            🏆
        </div>

        <h1 class="text-5xl font-bold mt-4">

            Certificate of Completion

        </h1>

    </div>

    <div class="p-16 text-center">

        <p class="text-slate-500 text-lg">

            This certificate is proudly presented to

        </p>

        <h2 class="text-5xl font-bold text-slate-900 mt-6">

            {{ auth()->user()->name }}

        </h2>

        <p class="text-slate-500 text-lg mt-8">

            for successfully completing

        </p>

        <h3 class="text-4xl font-bold text-indigo-600 mt-4">

            {{ $certificate->topic->title }}

        </h3>

        <div class="grid md:grid-cols-2 gap-8 mt-12">

            <div>

                <div class="text-sm text-slate-500">
                    Certificate Number
                </div>

                <div class="font-bold text-lg">

                    {{ $certificate->certificate_number }}

                </div>

            </div>

            <a
    href="{{ route(
        'certificates.download',
        $certificate
    ) }}"
    class="mt-6 inline-flex px-8 py-4 bg-indigo-600 text-white rounded-xl">

    Download PDF

</a>

            <div>

                <div class="text-sm text-slate-500">
                    Date Issued
                </div>

                <div class="font-bold text-lg">

                    {{ $certificate->issued_at->format('d M Y') }}

                </div>

            </div>

        </div>

        <div class="mt-16 border-t pt-8">

            <div class="font-bold text-xl">

                EduLearn LMS

            </div>

            <div class="text-slate-500">

                Authorized Learning Platform

            </div>

        </div>

    </div>

</div>

</div>

</div>

</x-app-layout>