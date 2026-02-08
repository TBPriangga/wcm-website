@props(['sermon'])

<div class="card hover:shadow-lg transition">
    @if ($sermon->image_url)
        <img src="{{ $sermon->image_url }}" alt="{{ $sermon->title }}" class="w-full h-48 object-cover">
    @else
        <div class="w-full h-48 bg-neutral-200 flex items-center justify-center">
            <svg class="w-16 h-16 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" />
            </svg>
        </div>
    @endif

    <div class="p-4">
        <!-- Series Badge -->
        @if ($sermon->series)
            <div
                class="inline-block px-3 py-1 bg-secondary-50 text-secondary-500 text-xs font-semibold rounded-full mb-3">
                {{ $sermon->series->title }}
            </div>
        @endif

        <h3 class="text-lg font-semibold text-neutral-500 mb-2 line-clamp-2">
            {{ $sermon->title }}
        </h3>

        <div class="flex items-center text-sm text-neutral-400 mb-2">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            {{ $sermon->preacher }}
        </div>

        <div class="flex items-center text-sm text-neutral-400 mb-4">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            {{ $sermon->formatted_date }}
        </div>

        <a href="{{ route('sermons.show', $sermon->id) }}" class="btn-outline w-full text-center">
            Lihat Khotbah
        </a>
    </div>
</div>
