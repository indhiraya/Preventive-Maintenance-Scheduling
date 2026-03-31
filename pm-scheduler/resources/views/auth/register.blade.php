<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" class="text-black">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Name')" class="text-black" />
            <x-text-input id="name" class="block mt-1 w-full bg-white text-black border-none" type="text" name="name"
                :value="old('name')" required autofocus />
        </div>
        
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" class="text-black" />
            <x-text-input id="email" class="block mt-1 w-full bg-white text-black border-none" type="email" name="email"
                :value="old('email')" required />
        </div>
        
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="text-black" />
            <x-text-input id="password" class="block mt-1 w-full bg-white text-black border-none" type="password"
                name="password" required />
        </div>
        
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-black" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full bg-white text-black border-none" type="password"
                name="password_confirmation" required />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-black hover:opacity-80"
               href="{{ route('login') }}">
                Already registered?
            </a>

            <button type="submit"
                class="ms-4 bg-[#E6DD2C] hover:opacity-90 text-black font-bold py-2 px-4 rounded">
                Register
            </button>
        </div>
    </form>
</x-guest-layout>