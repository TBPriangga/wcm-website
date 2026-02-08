@extends('layouts.app')

@section('title', 'Home - WCM Website')

@section('content')
<!-- Hero Section with Carousel -->
@if($carousels->count() > 0)
<section class="mb-8">
    <x-carousel :items="$carousels" />
</section>
@endif

<div class="container mx-auto px-4 pb-12">
    <!-- Welcome Section -->
    <section class="text-center mb-12">
        <h1 class="text-3xl md:text-4xl font-bold text-neutral-500 mb-4">
            Selamat Datang di WCM Website
        </h1>
        <p class="text-neutral-400 max-w-2xl mx-auto">
            Bersama membangun kehidupan yang penuh kasih, iman, dan pengharapan dalam Kristus Yesus
        </p>
    </section>

    <!-- Daily Word Section -->
    @if($todayWord)
    <section class="mb-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-neutral-500">Renungan Hari Ini</h2>
            <a href="{{ route('daily-word.index') }}" class="text-primary-500 hover:text-primary-600 text-sm font-medium">
                Lihat Semua →
            </a>
        </div>

        <div class="card p-6 md:p-8 bg-gradient-to-br from-primary-50 to-white">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl md:text-2xl font-semibold text-primary-500">
                    {{ $todayWord->verse }}
                </h3>
                <span class="text-sm text-neutral-400">
                    {{ $todayWord->formatted_date }}
                </span>
            </div>

            <p class="text-neutral-500 italic mb-4 text-base md:text-lg">
                "{{ $todayWord->content }}"
            </p>

            <p class="text-neutral-400 mb-6 line-clamp-3">
                {{ $todayWord->description }}
            </p>

            <a href="{{ route('daily-word.show', $todayWord->id) }}" class="btn-primary inline-block">
                Baca Selengkapnya
            </a>
        </div>
    </section>
    @endif

    <!-- Upcoming Events Section -->
    @if($upcomingEvents->count() > 0)
    <section class="mb-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-neutral-500">Event Mendatang</h2>
            <a href="{{ route('events.index') }}" class="text-primary-500 hover:text-primary-600 text-sm font-medium">
                Lihat Semua →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($upcomingEvents as $event)
                <x-event-card :event="$event" />
            @endforeach
        </div>
    </section>
    @endif

    <!-- Latest Sermons Section -->
    @if($latestSermons->count() > 0)
    <section class="mb-12">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-neutral-500">Khotbah Terbaru</h2>
            <a href="{{ route('sermons.index') }}" class="text-primary-500 hover:text-primary-600 text-sm font-medium">
                Lihat Semua →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($latestSermons as $sermon)
                <x-sermon-card :sermon="$sermon" />
            @endforeach
        </div>
    </section>
    @endif

    <!-- CTA Section -->
    <section class="bg-gradient-to-r from-primary-500 to-primary-600 rounded-2xl p-8 md:p-12 text-center text-white">
        <h2 class="text-2xl md:text-3xl font-bold mb-4">
            Bergabunglah dengan Kami
        </h2>
        <p class="text-primary-50 mb-6 max-w-2xl mx-auto">
            Mari bersama-sama bertumbuh dalam iman dan kasih Kristus. Jadilah bagian dari keluarga besar WCM.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            @guest
                <a href="{{ route('register') }}" class="bg-white text-primary-500 hover:bg-primary-50 font-semibold py-3 px-8 rounded-lg transition btn-touch">
                    Daftar Sekarang
                </a>
            @endguest
            <a href="{{ route('about') }}" class="bg-primary-400 hover:bg-primary-300 text-white font-semibold py-3 px-8 rounded-lg transition btn-touch">
                Tentang Kami
            </a>
        </div>
    </section>
</div>
@endsection