@extends('layouts.guest')

@section('title', 'Lupa Password - WCM Website')

@section('heading', 'Lupa Password')

@section('content')
<div class="mb-6 text-sm text-neutral-400">
    <p>Masukkan email Anda dan kami akan mengirimkan link untuk mereset password.</p>
</div>

<form method="POST" action="{{ route('password.email') }}" class="space-y-6">
    @csrf

    <!-- Email -->
    <div>
        <label for="email" class="block text-sm font-medium text-neutral-500 mb-2">
            Email
        </label>
        <input 
            id="email" 
            name="email" 
            type="email" 
            autocomplete="email" 
            required 
            value="{{ old('email') }}"
            class="input-field @error('email') border-red-500 @enderror"
            placeholder="nama@email.com"
        >
        @error('email')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Submit Button -->
    <div>
        <button type="submit" class="btn-primary w-full btn-touch">
            Kirim Link Reset Password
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