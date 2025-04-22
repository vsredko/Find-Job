<x-layout>
    <x-page-heading>
        {{ __('My Profile') }}
    </x-page-heading>

    <div class="max-w mx-auto sm:px-6 lg:px-8 space-y-6">
        <div>
            <x-section-heading>
                {{ __('Profile Information') }}
            </x-section-heading>

            <div class="max-w p-2 sm:p-8 bg-white/10 shadow sm:rounded-lg">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <section>
            <x-section-heading>
                {{ __('Update Password') }}
            </x-section-heading>

            <div class="max-w p-4 sm:p-8 bg-white/10 shadow sm:rounded-lg">
                @include('profile.partials.update-password-form')
            </div>
        </section>

        <section>
            <x-section-heading color="red-500">
                {{ __('Delete Account') }}
            </x-section-heading>

            <div class="max-w p-4 sm:p-8 bg-white/10 shadow sm:rounded-lg">
                @include('profile.partials.delete-profile-form')
            </div>
        </section>
    </div>
</x-layout>
@dd($errors)
