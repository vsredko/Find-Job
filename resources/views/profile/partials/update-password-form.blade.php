<section>
    <x-forms.form method="POST" action="{{ route('password.update') }}">
        @method('PUT')

        <p class="text-md text-gray-300 text-center">
            {{ __("Ensure your account is using a long, random password to stay secure.") }}
        </p>
        <x-forms.input :label="__('Current Password')" name="current_password" type="password" required />
        <x-forms.input :label="__('New Password')" name="password" type="password" required />
        <x-forms.input :label="__('Confirm Password')" name="password_confirmation" type="password" required />

        <div class="flex items-center gap-4">
            <x-forms.button>{{ __('Save') }}</x-forms.button>
            @if (session('status') === 'password-updated')
                <x-forms.status-message>
                    {{ __('Saved') }}
                </x-forms.status-message>
            @endif
        </div>
    </x-forms.form>
</section>
