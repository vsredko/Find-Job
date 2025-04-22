<section class="space-y-6">
    <p class="mt-1 text-md text-gray-300 text-center">
        {{ __('Please enter your password to confirm you would like to permanently delete your account.') }}
    </p>

    <x-forms.form id="delete-profile" method="POST" action="{{ route('profile.destroy') }}">
        @method('DELETE')

        <x-forms.input :label="__('Password')" name="verification_password" type="password" required/>
    </x-forms.form>

    <div class="flex justify-center">
        <x-forms.button
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="bg-red-500 "
        >{{ __('Delete Account') }}</x-forms.button>
    </div>

    <x-modal max-width="lg" name="confirm-user-deletion" focusable>
        <h2 class="text-lg text-center font-medium">
            {{ __('Are you sure you want to delete your account?') }}
        </h2>

        <p class="mt-1 text-sm text-gray-300">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted.') }}
        </p>

        <div class="mt-6 flex justify-end">
            <x-forms.button x-on:click="$dispatch('close')">
                {{ __('Cancel') }}
            </x-forms.button>

            <x-forms.button form="delete-profile" class="ms-3 bg-red-500">
                {{ __('Delete') }}
            </x-forms.button>
        </div>
    </x-modal>
</section>
