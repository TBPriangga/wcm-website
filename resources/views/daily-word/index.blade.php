@extends('layouts.app')

@section('title', 'Renungan Harian - WCM Website')

@section('content')
<div class="bg-gradient-to-b from-primary-50 to-white py-12">
    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-neutral-500 mb-4">
                Renungan Harian
            </h1>
            <p class="text-neutral-400 max-w-2xl mx-auto">
                Firman Tuhan adalah pelita bagi kaki kita dan terang untuk jalan kita
            </p>
        </div>

        <!-- Search & Filter -->
        <div class="card p-4 mb-8">
            <form method="GET" action="{{ route('daily-word.index') }}" class="space-y-4">
                <!-- Search -->
                <div>
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}"
                        placeholder="Cari ayat atau renungan..." 
                        class="input-field"
                    >
                </div>

                <!-- Filter Month -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <select name="month" class="input-field">
                        <option value="">Semua Bulan</option>
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                            </option>
                        @endfor
                    </select>

                    <select name="year" class="input-field">
                        <option value="">Pilih Tahun</option>
                        @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                            <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endfor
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
                    @if(request()->hasAny(['search', 'month', 'year']))
                    <a href="{{ route('daily-word.index') }}" class="btn-outline">
                        Reset
                    </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Daily Words List -->
        @if($dailyWords->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                @foreach($dailyWords as $word)
                    <x-daily-word-card :dailyWord="$word" />
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $dailyWords->links() }}
            </div>
        @else
            <x-empty-state 
                title="Tidak Ada Renungan" 
                message="Belum ada renungan yang tersedia atau tidak ditemukan hasil pencarian."
            />
        @endif
    </div>
</div>
@endsection