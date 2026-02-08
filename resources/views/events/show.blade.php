@extends('layouts.app')

@section('title', $event->title . ' - Event')

@section('content')
<div class="bg-gradient-to-b from-primary-50 to-white py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <!-- Back Button -->
            <a href="{{ route('events.index') }}" class="inline-flex items-center text-primary-500 hover:text-primary-600 mb-6">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke Event
            </a>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <!-- Event Image -->
                    @if($event->image_detail_url || $event->image_url)
                    <div class="card overflow-hidden mb-6">
                        <img 
                            src="{{ $event->image_detail_url ?? $event->image_url }}" 
                            alt="{{ $event->title }}" 
                            class="w-full"
                        >
                    </div>
                    @endif

                    <!-- Event Info -->
                    <div class="card p-6 md:p-8">
                        <!-- Status Badge -->
                        @if($event->is_upcoming)
                        <span class="inline-block px-3 py-1 bg-primary-100 text-primary-500 text-sm font-semibold rounded-full mb-4">
                            Event Mendatang
                        </span>
                        @else
                        <span class="inline-block px-3 py-1 bg-neutral-200 text-neutral-500 text-sm font-semibold rounded-full mb-4">
                            Event Selesai
                        </span>
                        @endif

                        <h1 class="text-2xl md:text-3xl font-bold text-neutral-500 mb-6">
                            {{ $event->title }}
                        </h1>

                        <!-- Event Details Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 pb-6 border-b">
                            <!-- Date & Time -->
                            <div class="flex items-start space-x-3">
                                <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-neutral-500">Tanggal & Waktu</p>
                                    <p class="text-sm text-neutral-400">{{ $event->formatted_date_time }}</p>
                                </div>
                            </div>

                            <!-- Location -->
                            <div class="flex items-start space-x-3">
                                <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-neutral-500">Lokasi</p>
                                    <p class="text-sm text-neutral-400">{{ $event->location }}</p>
                                </div>
                            </div>

                            <!-- Speaker -->
                            @if($event->has_speaker)
                            <div class="flex items-start space-x-3 md:col-span-2">
                                <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-neutral-500">Pembicara</p>
                                    <p class="text-sm text-neutral-400">
                                        {{ $event->speaker_name }}
                                        @if($event->speaker_role)
                                        <span class="text-neutral-300">• {{ $event->speaker_role }}</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Description -->
                        <div class="prose prose-lg max-w-none mb-8">
                            <h3 class="text-xl font-semibold text-neutral-500 mb-4">Tentang Event</h3>
                            <p class="text-neutral-400 leading-relaxed whitespace-pre-line">{{ $event->description }}</p>
                        </div>

                        <!-- Materials -->
                        @if($event->materials->count() > 0)
                        <div class="pt-6 border-t">
                            <h3 class="text-lg font-semibold text-neutral-500 mb-4">Materi Event</h3>
                            <div class="space-y-3">
                                @foreach($event->materials as $material)
                                <a href="{{ $material->file_url }}" target="_blank" class="flex items-center justify-between p-4 bg-neutral-50 rounded-lg hover:bg-neutral-100 transition">
                                    <div class="flex items-center">
                                        <svg class="w-8 h-8 text-primary-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                        <div>
                                            <p class="font-medium text-neutral-500">{{ $material->title }}</p>
                                            <p class="text-xs text-neutral-400">{{ $material->formatted_file_size }}</p>
                                        </div>
                                    </div>
                                    <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                </a>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <!-- CTA Section -->
                        @if($event->is_upcoming)
                        <div class="mt-8 pt-6 border-t">
                            <div class="bg-gradient-to-r from-primary-50 to-primary-100 rounded-lg p-6 text-center">
                                <h3 class="text-lg font-semibold text-neutral-500 mb-2">
                                    Tertarik untuk hadir?
                                </h3>
                                <p class="text-sm text-neutral-400 mb-4">
                                    Hubungi kami untuk informasi lebih lanjut atau konfirmasi kehadiran
                                </p>
                                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                                    <a href="https://wa.me/6281234567890" target="_blank" class="btn-primary inline-flex items-center justify-center">
                                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                        </svg>
                                        Hubungi via WhatsApp
                                    </a>
                                    @auth
                                    <button class="btn-outline">
                                        Konfirmasi Kehadiran
                                    </button>
                                    @else
                                    <a href="{{ route('login') }}" class="btn-outline">
                                        Login untuk Konfirmasi
                                    </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <!-- Speaker Card -->
                    @if($event->has_speaker && $event->speaker_image_url)
                    <div class="card p-6 mb-6">
                        <h3 class="text-lg font-semibold text-neutral-500 mb-4">Pembicara</h3>
                        <div class="text-center">
                            <img src="{{ $event->speaker_image_url }}" alt="{{ $event->speaker_name }}" class="w-24 h-24 rounded-full mx-auto mb-3 object-cover">
                            <h4 class="font-semibold text-neutral-500">{{ $event->speaker_name }}</h4>
                            @if($event->speaker_role)
                            <p class="text-sm text-neutral-400">{{ $event->speaker_role }}</p>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Related Events -->
                    @if($relatedEvents->count() > 0)
                    <div class="card p-6">
                        <h3 class="text-lg font-semibold text-neutral-500 mb-4">Event Lainnya</h3>
                        <div class="space-y-4">
                            @foreach($relatedEvents as $related)
                            <a href="{{ route('events.show', $related->id) }}" class="block group">
                                <div class="flex space-x-3">
                                    @if($related->image_url)
                                    <img src="{{ $related->image_url }}" alt="{{ $related->title }}" class="w-20 h-20 object-cover rounded-lg flex-shrink-0">
                                    @else
                                    <div class="w-20 h-20 bg-neutral-200 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <svg class="w-8 h-8 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    @endif
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-neutral-500 group-hover:text-primary-500 transition line-clamp-2 text-sm">
                                            {{ $related->title }}
                                        </p>
                                        <p class="text-xs text-neutral-400 mt-1">{{ $related->formatted_date }}</p>
                                    </div>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection