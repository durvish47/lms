<x-guest-layout>
    <div class="space-y-6">
        <div class="space-y-2">
            <h1 class="text-2xl font-semibold text-slate-900">Request an organization</h1>
            <p class="text-sm leading-6 text-slate-600">Submit your organization details and the request will wait for superadmin approval before any features are enabled.</p>
            <p class="text-sm leading-6 text-slate-500">The organization slug will be generated automatically from the organization name.</p>
        </div>

        <form method="POST" action="{{ route('organization-request.store') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="name" :value="__('Organization Name')" />
                <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <x-input-label for="contact_name" :value="__('Contact Person')" />
                    <x-text-input id="contact_name" class="block mt-1 w-full" type="text" name="contact_name" :value="old('contact_name')" required />
                    <x-input-error :messages="$errors->get('contact_name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="contact_email" :value="__('Contact Email')" />
                    <x-text-input id="contact_email" class="block mt-1 w-full" type="email" name="contact_email" :value="old('contact_email')" required />
                    <x-input-error :messages="$errors->get('contact_email')" class="mt-2" />
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <x-input-label for="email" :value="__('Organization Email')" />
                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="phone" :value="__('Phone')" />
                    <x-text-input id="phone" class="block mt-1 w-full" type="text" name="phone" :value="old('phone')" />
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>
            </div>

            <div>
                <x-input-label for="description" :value="__('Short Note')" />
                <textarea id="description" name="description" rows="4" class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">{{ old('description') }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center sm:justify-end">
                <a class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50" href="{{ route('login') }}">
                    Back to Login
                </a>

                <x-primary-button class="inline-flex items-center justify-center">
                    Submit Request
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
