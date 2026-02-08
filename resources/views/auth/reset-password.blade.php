@extends('layouts.guest')

@section('title', 'Reset Password - WCM Website')

@section('heading', 'Reset Password')

@section('content')
<form method="POST" action="{{ route('password.update') }}" class="space-y-6">
    @csrf

    <input type="hidden" name="token" value="{{ $token }}">
    <input type="hidden" name="email" value="{{ $email }}">

    <!-- Password -->
    <div>
        <label for="password" class="block text-sm font-medium text-neutral-500 mb-2">
            Password Baru
        </label>
        <input 
            id="password" 
            name="password" 
            type="password" 
            autocomplete="new-password" 
            required 
            class="input-field @error('password') border-red-500 @enderror"
            placeholder="Minimal 8 karakter"
        >
        @error('password')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Confirm Password -->
    <div>
        <label for="password_confirmation" class="block text-sm font-medium text-neutral-500 mb-2">
            Konfirmasi Password
        </label>
        <input 
            id="password_confirmation" 
            name="password_confirmation" 
            type="password" 
            autocomplete="new-password" 
            required 
            class="input-field"
            placeholder="Ulangi password"
        >
    </div>

    <!-- Submit Button -->
    <div>
        <button type="submit" class="btn-primary w-full btn-touch">
            Reset Password
        </button>
    </div>
</form>
@endsection

@section('footer')
<p class="text-center text-sm text-neutral-400">
    <a href="{{ route('login') }}" class="font-medium text-primary-500 hover:text-primary-600">
        Kembali ke Login
    </a>
</p>
@endsection