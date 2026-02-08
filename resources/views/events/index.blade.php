@extends('layouts.app')

@section('title', 'Event - WCM Website')

@section('content')
<div class="bg-gradient-to-b from-primary-50 to-white py-12">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-neutral-500 mb-4">
                Event Gereja
            </h1>
            <p class="text-neutral-400 max-w-2xl mx-auto">
                Ikuti kegiatan-kegiatan gereja dan jadilah bagian dari komunitas yang penuh kasih
            </p>
        </div>

        <!-- Tabs -->
        <div class="flex justify-center mb-8">
            <div class="card p-1 inline-flex">
                <a 
                    href="{{ route('events.index', ['tab' => 'upcoming']) }}" 
                    class="px-6 py-3 rounded-lg font-medium transition {{ $tab === 'upcoming' ? 'bg-primary-500 text-white' : 'text-neutral-400 hover:text-neutral-500' }}"
                >
                    Event Mendatang
                </a>
                <a 
                    href="{{ route('events.index', ['tab' => 'past']) }}" 
                    class="px-6 py-3 rounded-lg font-medium transition {{ $tab === 'past' ? 'bg-primary-500 text-white' : 'text-neutral-400 hover:text-neutral-500' }}"
                >
                    Event Selesai
                </a>
            </div>
        </div>

        <!-- Events Grid -->
        @if($events->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                @foreach($events as $event)
                    <div class="card hover:shadow-lg transition group">
                        @if($event->image_url)
                        <div class="relative overflow-hidden">
                            <img src="{{ $event->image_url }}" alt="{{ $event->title }}" class="w-full h-48 object-cover group-hover:scale-105 transition duration-300">
                            @if($event->is_upcoming)
                            <span class="absolute top-4 right-4 px-3 py-1 bg-primary-500 text-white text-xs font-semibold rounded-full">
                                Upcoming
                            </span>
                            @endif
                        </div>
                        @else
                        <div class="w-full h-48 bg-gradient-to-br from-primary-100 to-primary-50 flex items-center justify-center">
                            <svg class="w-16 h-16 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        @endif

                        <div class="p-6">
                            <!-- Date Badge -->
                            <div class="inline-block px-3 py-1 bg-primary-50 text-primary-500 text-xs font-semibold rounded-full mb-3">
                                {{ $event->formatted_date }}
                            </div>

                            <h3 class="text-lg font-semibold text-neutral-500 mb-2 line-clamp-2 group-hover:text-primary-500 transition">
                                {{ $event->title }}
                            </h3>

                            <p class="text-sm text-neutral-400 mb-4 line-clamp-2">
                                {{ $event->description }}
                            </p>

                            <div class="space-y-2 mb-4">
                                <!-- Time -->
                                <div class="flex items-center text-sm text-neutral-400">
                                    <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $event->formatted_time }} WIB
                                </div>

                                <!-- Location -->
                                <div class="flex items-center text-sm text-neutral-400">
                                    <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    {{ $event->location }}
                                </div>

                                <!-- Speaker -->
                                @if($event->has_speaker)
                                <div class="flex items-center text-sm text-neutral-400">
                                    <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    {{ $event->speaker_name }}
                                </div>
                                @endif
                            </div>

                            <a href="{{ route('events.show', $event->id) }}" class="btn-primary w-full text-center">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $events->appends(['tab' => $tab])->links() }}
            </div>
        @else
            <x-empty-state 
                title="Tidak Ada Event" 
                message="{{ $tab === 'upcoming' ? 'Belum ada event mendatang saat ini.' : 'Belum ada event yang telah selesai.' }}"
            />
        @endif
    </div>
</div>
@endsection