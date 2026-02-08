@extends('layouts.app')

@section('title', 'Khotbah - WCM Website')

@section('content')
<div class="bg-gradient-to-b from-secondary-50 to-white py-12">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-neutral-500 mb-4">
                Khotbah
            </h1>
            <p class="text-neutral-400 max-w-2xl mx-auto">
                Dengarkan dan pelajari firman Tuhan melalui khotbah-khotbah yang memberkati
            </p>
        </div>

        <!-- Search & Filter -->
        <div class="card p-4 mb-8">
            <form method="GET" action="{{ route('sermons.index') }}" class="space-y-4">
                <!-- Search -->
                <div>
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}"
                        placeholder="Cari judul atau pengkhotbah..." 
                        class="input-field"
                    >
                </div>

                <!-- Filters -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Series Filter -->
                    <select name="series" class="input-field">
                        <option value="">Semua Series</option>
                        @foreach($sermonSeries as $series)
                            <option value="{{ $series->id }}" {{ request('series') == $series->id ? 'selected' : '' }}>
                                {{ $series->title }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Preacher Filter -->
                    <select name="preacher" class="input-field">
                        <option value="">Semua Pengkhotbah</option>
                        @foreach($preachers as $preacher)
                            <option value="{{ $preacher }}" {{ request('preacher') == $preacher ? 'selected' : '' }}>
                                {{ $preacher }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Buttons -->
                <div class="flex gap-2">
                    <button type="submit" class="btn-primary flex-1">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        Cari
                    </button>
                    @if(request()->hasAny(['search', 'series', 'preacher']))
                    <a href="{{ route('sermons.index') }}" class="btn-outline">
                        Reset
                    </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Sermon Series -->
        @if($sermonSeries->count() > 0 && !request()->hasAny(['search', 'series', 'preacher']))
        <div class="mb-12">
            <h2 class="text-2xl font-bold text-neutral-500 mb-6">Seri Khotbah</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($sermonSeries->take(3) as $series)
                <a href="{{ route('sermons.series', $series->id) }}" class="card hover:shadow-lg transition group">
                    @if($series->image_url)
                    <img src="{{ $series->image_url }}" alt="{{ $series->title }}" class="w-full h-48 object-cover">
                    @else
                    <div class="w-full h-48 bg-gradient-to-br from-secondary-100 to-secondary-50 flex items-center justify-center">
                        <svg class="w-16 h-16 text-secondary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
                        </svg>
                    </div>
                    @endif
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-neutral-500 mb-2 group-hover:text-secondary-500 transition">
                            {{ $series->title }}
                        </h3>
                        <p class="text-sm text-neutral-400 mb-3 line-clamp-2">
                            {{ $series->description }}
                        </p>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-neutral-400">
                                {{ $series->total_sermons }} Khotbah
                            </span>
                            <span class="text-secondary-500 font-medium">
                                Lihat Series →
                            </span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Sermons List -->
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-neutral-500 mb-6">
                @if(request()->filled('search'))
                    Hasil Pencarian "{{ request('search') }}"
                @elseif(request()->filled('series'))
                    Khotbah dari Series
                @else
                    Semua Khotbah
                @endif
            </h2>

            @if($sermons->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    @foreach($sermons as $sermon)
                        <x-sermon-card :sermon="$sermon" />
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $sermons->links() }}
                </div>
            @else
                <x-empty-state 
                    title="Tidak Ada Khotbah" 
                    message="Belum ada khotbah yang tersedia atau tidak ditemukan hasil pencarian."
                />
            @endif
        </div>
    </div>
</div>
@endsection