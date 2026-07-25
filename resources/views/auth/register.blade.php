<x-guest-layout>
    <div class="space-y-6">
        <div class="space-y-2">
            <h1 class="text-2xl font-semibold text-slate-950">Register as an independent learner</h1>
            <p class="text-sm leading-6 text-slate-600">This free registration creates a personal learner account with no organization attached.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="name" :value="__('Name')" class="text-slate-700" />
                <x-text-input id="name" class="block mt-1 w-full border-slate-300 bg-white text-slate-900 placeholder:text-slate-400" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="email" :value="__('Email')" class="text-slate-700" />
                <x-text-input id="email" class="block mt-1 w-full border-slate-300 bg-white text-slate-900 placeholder:text-slate-400" type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" :value="__('Password')" class="text-slate-700" />
                <x-text-input id="password" class="block mt-1 w-full border-slate-300 bg-white text-slate-900 placeholder:text-slate-400"
                                type="password"
                                name="password"
                                required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-slate-700" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full border-slate-300 bg-white text-slate-900 placeholder:text-slate-400"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center sm:justify-end">
                <a class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50" href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>

                <x-primary-button class="inline-flex items-center justify-center gap-2">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M10 3.5v13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        <path d="M3.5 10h13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                    {{ __('Register for Free') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
