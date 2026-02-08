@extends('layouts.app')

@section('title', $dailyWord->verse . ' - Renungan Harian')

@section('content')
<div class="bg-gradient-to-b from-primary-50 to-white py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            <!-- Back Button -->
            <a href="{{ route('daily-word.index') }}" class="inline-flex items-center text-primary-500 hover:text-primary-600 mb-6">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>

            <!-- Content Card -->
            <div class="card p-6 md:p-10">
                <!-- Header -->
                <div class="border-b pb-6 mb-6">
                    <h1 class="text-2xl md:text-3xl font-bold text-primary-500 mb-2">
                        {{ $dailyWord->verse }}
                    </h1>
                    <p class="text-neutral-400">
                        {{ $dailyWord->formatted_date }}
                    </p>
                </div>

                <!-- Bible Verse -->
                <div class="bg-primary-50 border-l-4 border-primary-500 p-6 mb-8 rounded-r-lg">
                    <p class="text-lg md:text-xl text-neutral-500 italic leading-relaxed">
                        "{{ $dailyWord->content }}"
                    </p>
                </div>

                <!-- Reflection -->
                <div class="prose prose-lg max-w-none mb-8">
                    <h3 class="text-xl font-semibold text-neutral-500 mb-4">Renungan</h3>
                    <p class="text-neutral-400 leading-relaxed whitespace-pre-line">{{ $dailyWord->description }}</p>
                </div>

                <!-- Bible Link -->
                @if($dailyWord->bible_url)
                <div class="mb-8">
                    <a href="{{ $dailyWord->bible_url }}" target="_blank" class="btn-outline inline-flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        Baca di Alkitab
                    </a>
                </div>
                @endif

                <!-- Navigation -->
                <div class="flex flex-col sm:flex-row justify-between gap-4 pt-6 border-t">
                    @if($previous)
                    <a href="{{ route('daily-word.show', $previous->id) }}" class="btn-outline flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Sebelumnya
                    </a>
                    @else
                    <div></div>
                    @endif

                    @if($next)
                    <a href="{{ route('daily-word.show', $next->id) }}" class="btn-primary flex items-center justify-center">
                        Berikutnya
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection