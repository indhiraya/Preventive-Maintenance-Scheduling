<x-guest-layout>

    <div class="mb-4 text-sm text-[#083338] font-medium">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </div>

    <x-auth-session-status class="mb-4 font-bold text-green-600" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" class="text-pm-dark font-bold" />
            
            <x-text-input id="email" 
                class="block mt-1 w-full border-pm-neutral focus:border-pm-primary focus:ring-pm-primary shadow-sm" 
                type="email" 
                name="email" 
                :value="old('email')" 
                required autofocus />

            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <button type="submit"
                class="bg-pm-accent hover:bg-yellow-400 text-pm-dark font-bold py-2 px-4 rounded-lg shadow-md transition duration-200">
                {{ __('Email Password Reset Link') }}
            </button>
        </div>
    </form>

</x-guest-layout>