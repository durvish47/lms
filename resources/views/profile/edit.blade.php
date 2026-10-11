<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Account</p>
            <h2 class="mt-3 text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">
                {{ __('Profile Settings') }}
            </h2>
            <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-500 sm:text-base">
                Manage your name, email address, password, and account deletion preferences.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="page-card">
                <div class="max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="page-card">
                <div class="max-w-2xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="page-card">
                <div class="max-w-2xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
