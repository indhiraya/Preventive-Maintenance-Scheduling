<section class="text-gray-900">
    <header>
        <h2 class="text-xl font-bold text-gray-900">
            Update Password
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            Ensure your account is using a long, random password.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-4">
        @csrf
        @method('put')

        <x-text-input type="password" name="current_password" placeholder="Current Password" class="w-full bg-white border-gray-300 focus:border-pm-primary focus:ring-pm-primary rounded-lg shadow-sm text-gray-900" />
        <x-text-input type="password" name="password" placeholder="New Password" class="w-full bg-white border-gray-300 focus:border-pm-primary focus:ring-pm-primary rounded-lg shadow-sm text-gray-900" />
        <x-text-input type="password" name="password_confirmation" placeholder="Confirm Password" class="w-full bg-white border-gray-300 focus:border-pm-primary focus:ring-pm-primary rounded-lg shadow-sm text-gray-900" />

        <div class="pt-2">
            <button type="submit" class="bg-pm-accent hover:bg-yellow-500 text-pm-dark font-bold py-2.5 px-6 rounded-lg transition shadow-md">
                Save
            </button>
        </div>
    </form>
</section>