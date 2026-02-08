@extends('layouts.app')

@section('title', 'Tentang Kami - WCM Website')

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-b from-primary-500 to-primary-600 text-white py-16 md:py-24">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="text-3xl md:text-5xl font-bold mb-4">Tentang WCM</h1>
            <p class="text-lg md:text-xl text-primary-50">
                Selamat datang di World Christian Mission - Gereja yang hidup dalam kasih Kristus
            </p>
        </div>
    </div>
</div>

<!-- Vision & Mission -->
<div class="py-12 md:py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
                <!-- Vision -->
                <div class="card p-6 md:p-8 hover:shadow-xl transition-shadow">
                    <div class="w-14 h-14 bg-primary-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </div>
                    <h2 class="text-xl md:text-2xl font-bold text-neutral-500 mb-3">Visi Kami</h2>
                    <p class="text-neutral-400 leading-relaxed">
                        {{ $churchInfo['vision'] }}
                    </p>
                </div>

                <!-- Mission -->
                <div class="card p-6 md:p-8 hover:shadow-xl transition-shadow">
                    <div class="w-14 h-14 bg-secondary-100 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h2 class="text-xl md:text-2xl font-bold text-neutral-500 mb-3">Misi Kami</h2>
                    <p class="text-neutral-400 leading-relaxed">
                        {{ $churchInfo['mission'] }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Schedule & Contact -->
<div class="py-12 md:py-16 bg-neutral-50">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-8 md:mb-12">
                <h2 class="text-2xl md:text-3xl font-bold text-neutral-500 mb-3">Jadwal & Kontak</h2>
                <p class="text-neutral-400">Bergabunglah dengan kami dalam ibadah dan persekutuan</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
                <!-- Schedule -->
                <div class="card p-6 md:p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-lg md:text-xl font-bold text-neutral-500">Jadwal Ibadah</h3>
                    </div>
                    <div class="space-y-3">
                        @foreach($churchInfo['schedule'] as $day => $time)
                        <div class="flex items-center justify-between py-2 border-b border-neutral-200 last:border-0">
                            <span class="font-medium text-neutral-500">{{ $day }}</span>
                            <span class="text-neutral-400">{{ $time }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Contact -->
                <div class="card p-6 md:p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-secondary-100 rounded-lg flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-lg md:text-xl font-bold text-neutral-500">Hubungi Kami</h3>
                    </div>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-neutral-400 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="text-neutral-500">{{ $churchInfo['address'] }}</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-neutral-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <a href="tel:{{ $churchInfo['phone'] }}" class="text-neutral-500 hover:text-primary-500 transition">{{ $churchInfo['phone'] }}</a>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-neutral-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <a href="mailto:{{ $churchInfo['email'] }}" class="text-neutral-500 hover:text-primary-500 transition">{{ $churchInfo['email'] }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Discipleship Classes -->
<div class="py-12 md:py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-8 md:mb-12">
                <h2 class="text-2xl md:text-3xl font-bold text-neutral-500 mb-3">Kelas Pemuridan</h2>
                <p class="text-neutral-400 max-w-2xl mx-auto">
                    Bertumbuh bersama dalam iman melalui kelas-kelas pemuridan yang tersedia untuk semua usia
                </p>
            </div>

            @if($discipleshipClasses->count() > 0)
                @foreach($discipleshipClasses as $category => $classes)
                    <!-- Category Section -->
                    <div class="mb-10 md:mb-12">
                        <!-- Category Title - Always Centered -->
                        <div class="flex items-center justify-center mb-6">
                            <div class="w-1 h-8 bg-primary-500 rounded-full mr-3"></div>
                            <h3 class="text-xl md:text-2xl font-bold text-neutral-500">{{ $category }}</h3>
                        </div>

                        <!-- Classes Grid - Dynamic Layout -->
                        @php
                            $classCount = $classes->count();
                        @endphp

                        <div class="
                            @if($classCount === 1)
                                flex justify-center
                            @elseif($classCount === 2)
                                grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 max-w-4xl mx-auto
                            @else
                                grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6
                            @endif
                        ">
                            @foreach($classes as $class)
                            <div class="card group hover:shadow-xl transition-all duration-300 
                                {{ $classCount === 1 ? 'max-w-md w-full' : '' }}
                            ">
                                <!-- Image -->
                                @if($class->image_url)
                                <div class="aspect-video overflow-hidden rounded-t-lg">
                                    <img 
                                        src="{{ asset('storage/' . $class->image_url) }}" 
                                        alt="{{ $class->name }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                    >
                                </div>
                                @endif

                                <!-- Content -->
                                <div class="p-5 md:p-6">
                                    <h4 class="text-lg font-bold text-neutral-500 mb-2 group-hover:text-primary-500 transition-colors">
                                        {{ $class->name }}
                                    </h4>
                                    <p class="text-sm text-neutral-400 mb-4 line-clamp-3">
                                        {{ $class->description }}
                                    </p>

                                    <!-- Mentor Info -->
                                    @if($class->mentor_name)
                                    <div class="flex items-center text-sm text-neutral-400 pt-4 border-t border-neutral-100">
                                        <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        <span>Mentor: {{ $class->mentor_name }}</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @else
                <!-- Empty State -->
                <x-empty-state 
                    title="Belum Ada Kelas" 
                    message="Kelas pemuridan akan segera hadir."
                />
            @endif
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="bg-gradient-to-r from-primary-500 to-primary-600 py-12 md:py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto text-center text-white">
            <h2 class="text-2xl md:text-3xl font-bold mb-4">Bergabunglah Bersama Kami</h2>
            <p class="text-lg md:text-xl text-primary-50 mb-8">
                Mari bersama-sama bertumbuh dalam iman dan mengalami kasih Kristus
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" class="btn bg-white text-primary-500 hover:bg-primary-50 px-8 py-3 text-lg font-semibold rounded-lg transition">
                    Daftar Sekarang
                </a>
                <a href="{{ route('events.index') }}" class="btn bg-primary-400 text-white hover:bg-primary-300 px-8 py-3 text-lg font-semibold rounded-lg transition">
                    Lihat Event
                </a>
            </div>
        </div>
    </div>
</div>
@endsection