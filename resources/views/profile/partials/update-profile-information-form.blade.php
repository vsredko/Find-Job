<section>
    {{--    TO DO !!!!!!--}}
    <x-forms.form id="send-verification" method="POST" action="{{ route('verification.send') }}"/>

    <x-forms.form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @method('PATCH')

        <p class="text-xl text-gray-300 text-center">
            {{ __("User Information") }}
        </p>
        <p class="-mt-5 text-sm text-gray-300 text-center">
            {{ __("Update your account's profile information and email address.") }}
        </p>

        <x-forms.input label="Name" name="name" value="{{ $user->name }}" required/>

        <div>
            @if($user->hasVerifiedEmail())
                <x-forms.input label="Email" name="email" type="email" value="{{ $user->email }}" class="text-green-500" required/>
            @endif

            @if (! $user->hasVerifiedEmail())
                <x-forms.input label="Email" name="email" type="email" value="{{ $user->email }}" required/>

                <div>
                    <p class="text-sm mt-2 text-gray-500">
                        {{ __('Your email address is unverified.') }}

                        <button form="send-verification"
                                class="underline text-sm text-gray-400 hover:text-gray-300 focus:text-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>

                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <x-forms.status-message :has-scroll="false">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </x-forms.status-message>
                    @endif
                </div>
            @endif
        </div>

        <x-forms.divider/>

        <p class="text-xl text-gray-300 text-center">
            {{ __("Employer Information") }}
        </p>
        <p class="-mt-5 text-sm text-gray-300 text-center">
            {{ __("Update your employer name and logo.") }}
        </p>

        <x-forms.input label="Employer Name" name="employer" value="{{ $user->employer->name }}" required/>

        <div>
            <x-forms.input label="Employer Logo" name="logo" type="file"/>
            <p class="text-sm mt-2 text-gray-500">
                {{ __('Choose a new logo if you want to change it.') }}
            </p>
        </div>

        <div class="flex items-center gap-4">
            <x-forms.button>{{ __('Save') }}</x-forms.button>
            @if (session('status') === 'profile-updated')
                <x-forms.status-message>
                    {{ __('Saved') }}
                </x-forms.status-message>
            @endif
        </div>
    </x-forms.form>
</section>
