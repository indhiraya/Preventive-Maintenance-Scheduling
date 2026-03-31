<section class="text-gray-900">
    <header>
        <h2 class="text-xl font-bold text-gray-900">
            Profile Information
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            Update your account's profile information and email address.
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="space-y-2">
            <x-input-label for="name" :value="__('Name')" class="font-bold text-gray-700" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full bg-white border-gray-300 focus:border-pm-primary focus:ring-pm-primary rounded-lg shadow-sm text-gray-900" :value="old('name', $user->name)" required autofocus autocomplete="name" />
        </div>

        <div class="space-y-2">
            <x-input-label for="email" :value="__('Email')" class="font-bold text-gray-700" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full bg-white border-gray-300 focus:border-pm-primary focus:ring-pm-primary rounded-lg shadow-sm text-gray-900" :value="old('email', $user->email)" required autocomplete="username" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="bg-pm-accent hover:bg-yellow-500 text-pm-dark font-bold py-2.5 px-6 rounded-lg transition shadow-md">
                Save
            </button>
        </div>
    </form>
</section>