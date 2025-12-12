<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Update Profile') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Update your profile information including bio, avatar URL, and address.') }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.bio.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf

        <!-- Avatar URL Field -->
        <div>
            <x-input-label for="avatar_url" :value="__('Avatar URL')" />
            <input id="avatar_url" name="avatar_url" type="file" class="mt-1 block w-full" placeholder="https://example.com/avatar.jpg" value="{{ old('avatar_url', $user->profile?->avatar_url) }}" />
            <x-input-error :messages="$errors->updateProfile->get('avatar_url')" class="mt-2" />
        </div>


        <!-- Bio Field -->
        <div>
            <x-input-label for="bio" :value="__('Bio')" />
            <x-textarea-input
                id="bio"
                name="bio"
                rows="5"
                class="mt-1 block w-full"
                placeholder="Tell us about yourself..."
            >{{ old('bio', $user->profile?->bio) }}</x-textarea-input>
            <x-input-error :messages="$errors->updateProfile->get('bio')" class="mt-2" />
        </div>

        <!-- Address Field (Important for Geo-Location) -->
        <div>
            <x-input-label for="address" :value="__('Address')" />
            <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" placeholder="e.g., 123 Main St, Anytown, ST 12345" value="{{ old('address', $user->profile?->address) }}" />
            <x-input-error :messages="$errors->updateProfile->get('address')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>