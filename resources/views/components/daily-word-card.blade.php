@props(['dailyWord'])

<div class="card hover:shadow-lg transition p-6">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-primary-500">
            {{ $dailyWord->verse }}
        </h3>
        <span class="text-sm text-neutral-400">
            {{ $dailyWord->formatted_date }}
        </span>
    </div>

    <p class="text-neutral-500 italic mb-4">
        "{{ Str::limit($dailyWord->content, 150) }}"
    </p>

    <p class="text-sm text-neutral-400 mb-4 line-clamp-3">
        {{ $dailyWord->description }}
    </p>

    <a href="{{ route('daily-word.show', $dailyWord->id) }}"
        class="text-primary-500 hover:text-primary-600 font-medium text-sm flex items-center">
        Baca Selengkapnya
        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
    </a>
</div>
