<x-guest-layout>
    <x-auth-session-status class="mb-4 text-[#083338] font-medium" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" class="text-[#083338] font-bold" />
            <x-text-input id="email" 
                class="block mt-1 w-full border-pm-neutral focus:border-pm-primary focus:ring-pm-primary text-[#083338]" 
                type="email" 
                name="email" 
                :value="old('email')" 
                required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="text-[#083338] font-bold" />
            <x-text-input id="password" 
                class="block mt-1 w-full border-pm-neutral focus:border-pm-primary focus:ring-pm-primary text-[#083338]" 
                type="password" 
                name="password" 
                required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500" />
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-pm-neutral text-pm-accent shadow-sm focus:ring-pm-primary" name="remember">
                <span class="ms-2 text-sm text-[#083338] font-bold">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-6">
            <div class="text-sm">
                @if (Route::has('password.request'))
                    <a class="text-[#083338] hover:text-pm-accent underline transition duration-150 font-medium" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
                <span class="text-[#083338] mx-1">/</span>
                <a class="text-[#083338] hover:text-pm-accent underline font-bold transition duration-150" href="{{ route('register') }}">
                    {{ __('Sign up') }}
                </a>
            </div>

            <button type="submit" 
                class="bg-pm-accent hover:bg-yellow-400 text-[#083338] font-bold py-2 px-6 rounded-lg shadow-md transition duration-200">
                {{ __('Log in') }}
            </button>
        </div>
    </form>
</x-guest-layout>