{{-- resources/views/auth/profile.blade.php --}}

@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<div class="max-w-2xl mx-auto">

    {{--@include('partials.flash-messages')--}}

    @if(session('status') === 'profile-updated')
        <div x-data="{show: true}" x-show="show"
            x-init="setTimeout(() => show = false, 400)"
                class="mb-4 p-3 bg-green-50 border border-green-200 
                    text-green-800 text-sm rounded-xl flex item-center gap-2">
            <i class="ti ti-check text-green-500" aria-hidden="true"></i>
            Profile updated successfully.
        </div>
    @endif

    <h1 class="text-2xl font-semibold text-gray-900 mb-6">Edit Profile</h1>

    <form action="{{ route('profile.update') }}" method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PATCH')


        {{-- Show errors from default bag --}}
        @if($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-200 
                    text-red-800 text-sm rounded-xl">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach

            </div>
        @endif
        {{-- ── Avatar ──────────────────────────────────────── --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-6 mb-5">
            <h2 class="text-base font-medium text-gray-900 mb-4">Profile photo</h2>

            <div class="flex items-center gap-5">
                <img src="{{ $user->avatar_url }}"
                     alt="{{ $user->name }}"
                     class="w-20 h-20 rounded-full object-cover border border-gray-200">

                <div>
                    <input type="file" name="avatar" id="avatar"
                           accept="image/*" class="hidden"
                           onchange="document.getElementById('avatar-preview').src =
                                     URL.createObjectURL(this.files[0])">
                    <label for="avatar"
                           class="cursor-pointer text-sm font-medium text-blue-600
                                  hover:text-blue-800">
                        Change photo
                    </label>
                    <p class="text-xs text-gray-400 mt-1">JPG, PNG or GIF. Max 1MB.</p>
                </div>
            </div>

            @error('avatar')
                <p class="form-error mt-2">{{ $message }}</p>
            @enderror
        </div>

        {{-- ── Account info ─────────────────────────────────── --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-6 mb-5">
            <h2 class="text-base font-medium text-gray-900 mb-4">Account</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label" for="name">Full name</label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name', $user->name) }}"
                           class="form-input @error('name') border-red-500 @enderror">
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label" for="email">Email address</label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email', $user->email) }}"
                           class="form-input @error('email') border-red-500 @enderror">
                    @error('email') <p class="form-error">{{ $message }}</p> @enderror
                    @if(! $user->hasVerifiedEmail())
                        <p class="text-xs text-yellow-600 mt-1">
                            Email not verified.
                            <a href="{{ route('verification.notice') }}"
                               class="underline">Verify now</a>
                        </p>
                    @endif
                </div>

                <div>
                    <label class="form-label" for="username">Username</label>
                    <div class="flex">
                        <span class="inline-flex items-center px-3 border border-r-0
                                     border-gray-300 bg-gray-50 text-gray-500 text-sm
                                     rounded-l-lg">@</span>
                        <input type="text" id="username" name="username"
                               value="{{ old('username', $user->profile->username) }}"
                               class="form-input rounded-l-none
                                      @error('username') border-red-500 @enderror">
                    </div>
                    @error('username') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label" for="location">Location</label>
                    <input type="text" id="location" name="location"
                           value="{{ old('location', $user->profile->location) }}"
                           placeholder="City, Country"
                           class="form-input @error('location') border-red-500 @enderror">
                    @error('location') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="mt-4">
                <label class="form-label" for="bio">Bio</label>
                <textarea id="bio" name="bio" rows="3"
                          placeholder="Tell us a little about yourself"
                          class="form-input @error('bio') border-red-500 @enderror">{{ old('bio', $user->profile->bio) }}</textarea>
                @error('bio') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- ── Social links ─────────────────────────────────── --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-6 mb-5">
            <h2 class="text-base font-medium text-gray-900 mb-4">Social links</h2>

            <div class="space-y-4">
                @foreach([
                    ['field' => 'website',  'label' => 'Website',  'prefix' => 'https://'],
                    ['field' => 'twitter',  'label' => 'Twitter',  'prefix' => 'twitter.com/'],
                    ['field' => 'github',   'label' => 'GitHub',   'prefix' => 'github.com/'],
                    ['field' => 'linkedin', 'label' => 'LinkedIn', 'prefix' => 'linkedin.com/in/'],
                ] as $social)
                    <div>
                        <label class="form-label" for="{{ $social['field'] }}">
                            {{ $social['label'] }}
                        </label>
                        <div class="flex">
                            <span class="inline-flex items-center px-3 border border-r-0
                                         border-gray-300 bg-gray-50 text-gray-500 text-sm
                                         rounded-l-lg whitespace-nowrap">
                                {{ $social['prefix'] }}
                            </span>
                            <input type="text"
                                   id="{{ $social['field'] }}"
                                   name="{{ $social['field'] }}"
                                   value="{{ old($social['field'], $user->profile->{$social['field']}) }}"
                                   class="form-input rounded-l-none">
                        </div>
                        @error($social['field'])
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ── Preferences ──────────────────────────────────── --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-6 mb-5">
            <h2 class="text-base font-medium text-gray-900 mb-4">Preferences</h2>

            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-700">Email notifications</p>
                        <p class="text-xs text-gray-400">Receive emails about activity on your posts</p>
                    </div>
                    <input type="checkbox" name="email_notifications"
                           value="1"
                           {{ old('email_notifications', $user->profile->email_notifications) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-blue-600">
                </div>

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-700">Public profile</p>
                        <p class="text-xs text-gray-400">Allow anyone to view your profile page</p>
                    </div>
                    <input type="checkbox" name="is_public"
                           value="1"
                           {{ old('is_public', $user->profile->is_public) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-blue-600">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-between">
            <x-button type="submit">Save changes</x-button>

            <a href="{{ route('dashboard') }}"
               class="text-sm text-gray-500 hover:text-gray-700">
                Cancel
            </a>
        </div>

    </form>
    {{-- Password form --}}
    <div class="bg-white p-6 mt-8 pt-8 border  border-gray-200 rounded-2xl">
        <h2 class="text-lg font-semibold text-gray-900 mb-5">Update Password</h2>
        {{-- Password updated flash--}}
        @if(session('status') === 'password-updated')
            <div x-data="{show: true}" x-show="show"
                x-init="setTimeout(() => show = false, 4000)"
                class="mb-4 p-3 bg-green-50 border border-green-200
                    text-green-800 text-sm rounded-xl">
                Password updated successfully.
            </div>
        @endif

        <form action="{{ route('profile.password') }}" method="POST">
            @csrf 
            @method('PATCH')

            {{-- Show errors from updatePassword bag --}}
            @if($errors->updatePassword->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200
                            text-red-800 text-sm rounded-xl">
                    @foreach($errors->updatePassword->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            <div class="mb-4">
                <label class="form-label" for="current_password">
                    Current password
                </label>
                <input type="password" id="current_password"
                       name="current_password"
                       class="form-input
                              @if($errors->updatePassword->has('current_password'))
                                  border-red-500
                              @endif">
                @if($errors->updatePassword->has('current_password'))
                    <p class="form-error">
                        {{ $errors->updatePassword->first('current_password') }}
                    </p>
                @endif
            </div>
            <div class="mb-4">
                <label class="form-label" for="password">New password</label>
                <input type="password" id="password" name="password"
                       class="form-input
                              @if($errors->updatePassword->has('password'))
                                  border-red-500
                              @endif">
                @if($errors->updatePassword->has('password'))
                    <p class="form-error">
                        {{ $errors->updatePassword->first('password') }}
                    </p>
                @endif
            </div>
            <div class="mb-6">
                <label class="form-label" for="password_confirmation">
                    Confirm new password
                </label>
                <input type="password" id="password_confirmation"
                       name="password_confirmation"
                       class="form-input">
            </div>
            <x-button type="submit">Update password</x-button>
        </form>
    </div>
    

    {{-- ── Danger zone ──────────────────────────────────────── --}}
    <div class="mt-8 bg-white border border-red-200 rounded-2xl p-6">
        <h2 class="text-base font-medium text-red-600 mb-2">Danger zone</h2>
        <p class="text-sm text-gray-500 mb-4">
            Permanently delete your account and all your posts. This cannot be undone.
        </p>

        <form action="{{ route('profile.destroy') }}" method="POST"
              onsubmit="return confirm('Are you sure? This cannot be undone.')">
            @csrf
            @method('DELETE')

            <div class="flex items-end gap-3">
                <div class="flex-1">
                    <label class="form-label" for="delete_password">
                        Confirm your password
                    </label>
                    <input type="password" id="delete_password" name="password"
                           class="form-input @error('password') border-red-500 @enderror"
                           placeholder="Enter your password to confirm">
                    @error('password')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <x-button variant="danger" type="submit">
                    Delete account
                </x-button>
            </div>
        </form>
    </div>

@endsection