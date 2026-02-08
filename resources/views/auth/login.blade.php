@extends('layouts.guest')

@section('title', 'Login - WCM Website')

@section('heading', 'Selamat Datang')

@section('content')
<form method="POST" action="{{ route('login') }}" class="space-y-6">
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

    <!-- Password -->
    <div>
        <label for="password" class="block text-sm font-medium text-neutral-500 mb-2">
            Password
        </label>
        <input 
            id="password" 
            name="password" 
            type="password" 
            autocomplete="current-password" 
            required 
            class="input-field @error('password') border-red-500 @enderror"
            placeholder="Masukkan password"
        >
        @error('password')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Remember Me & Forgot Password -->
    <div class="flex items-center justify-between">
        <div class="flex items-center">
            <input 
                id="remember" 
                name="remember" 
                type="checkbox" 
                class="h-4 w-4 text-primary-500 focus:ring-primary-500 border-neutral-300 rounded"
            >
            <label for="remember" class="ml-2 block text-sm text-neutral-500">
                Ingat saya
            </label>
        </div>

        <div class="text-sm">
            <a href="{{ route('password.request') }}" class="font-medium text-primary-500 hover:text-primary-600">
                Lupa password?
            </a>
        </div>
    </div>

    <!-- Submit Button -->
    <div>
        <button type="submit" class="btn-primary w-full btn-touch">
            Masuk
        </button>
    </div>
</form>
@endsection

@section('footer')
<p class="text-center text-sm text-neutral-400">
    Belum punya akun?
    <a href="{{ route('register') }}" class="font-medium text-primary-500 hover:text-primary-600">
        Daftar sekarang
    </a>
</p>
@endsection