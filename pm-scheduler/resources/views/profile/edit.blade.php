<x-app-layout>
    <x-slot name="header">
        {{ __('Profile') }}
    </x-slot>

    <div class="h-full flex flex-col overflow-hidden px-8 pb-8">
        
        <div class="flex-1 overflow-y-auto min-h-0 py-8">
            <div class="max-w-5xl mx-auto space-y-8">

                <div class="p-8 bg-white rounded-xl shadow-sm border border-gray-100">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div class="p-8 bg-white rounded-xl shadow-sm border border-gray-100">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <div class="p-8 bg-white rounded-xl shadow-sm border border-gray-100">
                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>