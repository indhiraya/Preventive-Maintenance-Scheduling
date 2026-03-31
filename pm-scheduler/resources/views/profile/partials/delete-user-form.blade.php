<section class="space-y-6">
    <header>
        <h2 class="text-xl font-bold text-red-600">
            Delete Account
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            Once deleted, your account cannot be recovered. Please download any data you wish to retain.
        </p>
    </header>

    <button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-2.5 rounded-lg shadow-md transition">
        Delete Account
    </button>

    <x-modal name="confirm-user-deletion" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-8 bg-white">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold text-gray-900">
                Are you sure you want to delete your account?
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                Please enter your password to confirm you would like to permanently delete your account.
            </p>

            <div class="mt-6">
                <x-text-input id="password" name="password" type="password" class="mt-1 block w-full border-gray-300 focus:border-red-500 focus:ring-red-500 rounded-lg" placeholder="Password" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-bold">
                    Cancel
                </button>
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg font-bold shadow-lg">
                    Confirm Delete
                </button>
            </div>
        </form>
    </x-modal>
</section>