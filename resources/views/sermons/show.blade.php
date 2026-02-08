@extends('layouts.app')

@section('title', $sermon->title . ' - Khotbah')

@section('content')
<div class="bg-gradient-to-b from-secondary-50 to-white py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-6xl mx-auto">
            <!-- Back Button -->
            <a href="{{ route('sermons.index') }}" class="inline-flex items-center text-secondary-500 hover:text-secondary-600 mb-6">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <!-- Video Player -->
                    @if($sermon->has_video)
                    <div class="card overflow-hidden mb-6">
                        <div class="aspect-w-16 aspect-h-9 bg-black">
                            <iframe 
                                src="{{ $sermon->youtube_embed_url }}" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen
                                class="w-full h-full"
                                style="min-height: 400px;"
                            ></iframe>
                        </div>
                    </div>
                    @elseif($sermon->image_url)
                    <div class="card overflow-hidden mb-6">
                        <img src="{{ $sermon->image_url }}" alt="{{ $sermon->title }}" class="w-full">
                    </div>
                    @endif

                    <!-- Sermon Info -->
                    <div class="card p-6 md:p-8">
                        @if($sermon->series)
                        <a href="{{ route('sermons.series', $sermon->series->id) }}" class="inline-block px-3 py-1 bg-secondary-100 text-secondary-500 text-sm font-semibold rounded-full mb-4 hover:bg-secondary-200 transition">
                            {{ $sermon->series->title }}
                        </a>
                        @endif

                        <h1 class="text-2xl md:text-3xl font-bold text-neutral-500 mb-4">
                            {{ $sermon->title }}
                        </h1>

                        <div class="flex flex-wrap gap-4 text-sm text-neutral-400 mb-6 pb-6 border-b">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                {{ $sermon->preacher }}
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                {{ $sermon->formatted_date }}
                            </div>
                        </div>

                        <div class="prose prose-lg max-w-none">
                            <p class="text-neutral-400 leading-relaxed whitespace-pre-line">{{ $sermon->description }}</p>
                        </div>

                        <!-- Materials -->
                        @if($sermon->materials->count() > 0)
                        <div class="mt-8 pt-6 border-t">
                            <h3 class="text-lg font-semibold text-neutral-500 mb-4">Materi Khotbah</h3>
                            <div class="space-y-3">
                                @foreach($sermon->materials as $material)
                                <a href="{{ $material->file_url }}" target="_blank" class="flex items-center justify-between p-4 bg-neutral-50 rounded-lg hover:bg-neutral-100 transition">
                                    <div class="flex items-center">
                                        <svg class="w-8 h-8 text-secondary-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <!-- Related Sermons -->
                    @if($relatedSermons->count() > 0)
                    <div class="card p-6 mb-6">
                        <h3 class="text-lg font-semibold text-neutral-500 mb-4">Khotbah Terkait</h3>
                        <div class="space-y-4">
                            @foreach($relatedSermons as $related)
                            <a href="{{ route('sermons.show', $related->id) }}" class="block group">
                                <div class="flex space-x-3">
                                    @if($related->image_url)
                                    <img src="{{ $related->image_url }}" alt="{{ $related->title }}" class="w-24 h-24 object-cover rounded-lg flex-shrink-0">
                                    @else
                                    <div class="w-24 h-24 bg-neutral-200 rounded-lg flex items-center justify-center flex-shrink-0">
                                        <svg class="w-8 h-8 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
                                        </svg>
                                    </div>
                                    @endif
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-neutral-500 group-hover:text-secondary-500 transition line-clamp-2 text-sm">
                                            {{ $related->title }}
                                        </p>
                                        <p class="text-xs text-neutral-400 mt-1">{{ $related->preacher }}</p>
                                        <p class="text-xs text-neutral-300 mt-1">{{ $related->formatted_date }}</p>
                                    </div>
                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Series Info -->
                    @if($sermon->series)
                    <div class="card p-6">
                        <h3 class="text-lg font-semibold text-neutral-500 mb-4">Tentang Series</h3>
                        <h4 class="font-medium text-neutral-500 mb-2">{{ $sermon->series->title }}</h4>
                        <p class="text-sm text-neutral-400 mb-4">{{ $sermon->series->description }}</p>
                        <a href="{{ route('sermons.series', $sermon->series->id) }}" class="btn-outline w-full text-center text-sm">
                            Lihat Semua Khotbah
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection