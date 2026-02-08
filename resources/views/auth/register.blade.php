@extends('layouts.guest')

@section('title', 'Daftar - WCM Website')

@section('heading', 'Buat Akun Baru')

@section('content')
<form method="POST" action="{{ route('register') }}" class="space-y-6">
    @csrf

    <!-- Name -->
    <div>
        <label for="name" class="block text-sm font-medium text-neutral-500 mb-2">
            Nama Lengkap
        </label>
        <input 
            id="name" 
            name="name" 
            type="text" 
            autocomplete="name" 
            required 
            value="{{ old('name') }}"
            class="input-field @error('name') border-red-500 @enderror"
            placeholder="John Doe"
        >
        @error('name')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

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

    <!-- Phone Number -->
    <div>
        <label for="phone_number" class="block text-sm font-medium text-neutral-500 mb-2">
            Nomor Telepon <span class="text-neutral-300">(Opsional)</span>
        </label>
        <input 
            id="phone_number" 
            name="phone_number" 
            type="tel" 
            autocomplete="tel" 
            value="{{ old('phone_number') }}"
            class="input-field @error('phone_number') border-red-500 @enderror"
            placeholder="08123456789"
        >
        @error('phone_number')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Password -->
    <div>
        <label for="password" class="block text-sm font-medium text-neutral-500 mb-2">
            Password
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
            Daftar
        </button>
    </div>
</form>
@endsection

@section('footer')
<p class="text-center text-sm text-neutral-400">
    Sudah punya akun?
    <a href="{{ route('login') }}" class="font-medium text-primary-500 hover:text-primary-600">
        Login di sini
    </a>
</p>
@endsection