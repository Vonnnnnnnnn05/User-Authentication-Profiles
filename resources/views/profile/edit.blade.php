@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-white">Edit Profile</h1>
        <p class="text-sm text-gray-400">Update your account's profile information and email address.</p>
    </div>

    @if($errors->any())
        <div class="mb-6 rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3 text-sm text-red-400">
            <ul class="list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="space-y-8">
        {{-- Profile Information Form --}}
        <div class="rounded-2xl border border-white/10 bg-gray-900/50 p-6 backdrop-blur-xl sm:p-8">
            <h2 class="mb-6 text-lg font-medium text-white">Profile Information</h2>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Photo --}}
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Profile Photo</label>
                    <div class="flex items-center gap-6">
                        @if($user->profile_photo_path)
                            <img src="{{ asset('storage/' . $user->profile_photo_path) }}" class="h-16 w-16 rounded-full object-cover ring-2 ring-white/10">
                        @else
                            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-white/10 text-xl font-bold text-white ring-2 ring-white/10">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="flex items-center gap-3">
                            <label class="cursor-pointer rounded-lg border border-white/10 bg-white/5 px-3 py-2 text-sm font-medium text-white hover:bg-white/10">
                                <span>Change</span>
                                <input type="file" name="profile_photo" class="hidden" accept="image/jpeg,image/png,image/webp">
                            </label>
                            @if($user->profile_photo_path)
                                <button form="delete-photo-form" type="submit" class="rounded-lg px-3 py-2 text-sm font-medium text-red-400 hover:bg-red-500/10">Remove</button>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    {{-- Name --}}
                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-medium text-gray-300">Name</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-gray-300">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>

                    {{-- Phone --}}
                    <div class="sm:col-span-2">
                        <label for="phone" class="mb-1.5 block text-sm font-medium text-gray-300">Phone</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                    </div>

                    {{-- Bio --}}
                    <div class="sm:col-span-2">
                        <label for="bio" class="mb-1.5 block text-sm font-medium text-gray-300">Bio</label>
                        <textarea id="bio" name="bio" rows="4" class="w-full rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">{{ old('bio', $user->bio) }}</textarea>
                    </div>
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('profile.show') }}" class="rounded-xl px-4 py-2.5 text-sm font-medium text-gray-300 hover:bg-white/5">Cancel</a>
                    <button type="submit" class="rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg hover:shadow-violet-500/25">Save Changes</button>
                </div>
            </form>

            <form id="delete-photo-form" method="POST" action="{{ route('profile.photo.delete') }}" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>

        {{-- Password Update Form (Handled by Fortify) --}}
        <div class="rounded-2xl border border-white/10 bg-gray-900/50 p-6 backdrop-blur-xl sm:p-8">
            <h2 class="mb-6 text-lg font-medium text-white">Update Password</h2>
            
            <form method="POST" action="{{ route('user-password.update') }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="mb-1.5 block text-sm font-medium text-gray-300">Current Password</label>
                    <input id="current_password" type="password" name="current_password" required class="w-full max-w-md rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-gray-300">New Password</label>
                    <input id="password" type="password" name="password" required class="w-full max-w-md rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-300">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="w-full max-w-md rounded-xl border border-white/10 bg-white/5 px-4 py-2.5 text-sm text-white outline-none focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20">
                </div>

                <div class="flex justify-start">
                    <button type="submit" class="rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg hover:shadow-violet-500/25">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
