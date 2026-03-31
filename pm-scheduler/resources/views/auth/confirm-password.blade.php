<x-guest-layout>
    <div class="mb-4 text-sm text-pm-dark">
        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div>
            <x-input-label for="password" :value="__('Password')" class="text-pm-dark font-semibold" />

            <x-text-input id="password" class="block mt-1 w-full border-pm-neutral focus:border-pm-primary focus:ring-pm-primary shadow-sm"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex justify-end mt-4">
            <x-primary-button class="bg-pm-primary hover:bg-pm-dark active:bg-pm-dark shadow-lg shadow-pm-primary/20">
                {{ __('Confirm') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
