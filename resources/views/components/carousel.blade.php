@props(['items'])

<div x-data="carousel()" class="relative overflow-hidden rounded-lg">
    <!-- Slides -->
    <div class="relative h-64 sm:h-80 md:h-96">
        @foreach($items as $index => $item)
        <div 
            x-show="currentSlide === {{ $index }}"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform translate-x-full"
            x-transition:enter-end="opacity-100 transform translate-x-0"
            x-transition:leave="transition ease-in duration-300"
            x-transition:leave-start="opacity-100 transform translate-x-0"
            x-transition:leave-end="opacity-0 transform -translate-x-full"
            class="absolute inset-0"
        >
            @if($item->link_url)
            <a href="{{ $item->link_url }}" class="block h-full">
                <img src="{{ $item->image_url }}" alt="Slide {{ $index + 1 }}" class="w-full h-full object-cover">
            </a>
            @else
            <img src="{{ $item->image_url }}" alt="Slide {{ $index + 1 }}" class="w-full h-full object-cover">
            @endif
        </div>
        @endforeach
    </div>

    <!-- Controls -->
    <button 
        @click="prevSlide()"
        class="absolute left-2 sm:left-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white p-2 rounded-full btn-touch"
    >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
    </button>

    <button 
        @click="nextSlide()"
        class="absolute right-2 sm:right-4 top-1/2 -translate-y-1/2 bg-white/80 hover:bg-white p-2 rounded-full btn-touch"
    >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
    </button>

    <!-- Indicators -->
    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex space-x-2">
        @foreach($items as $index => $item)
        <button 
            @click="currentSlide = {{ $index }}"
            class="w-2 h-2 rounded-full transition"
            :class="currentSlide === {{ $index }} ? 'bg-white w-8' : 'bg-white/50'"
        ></button>
        @endforeach
    </div>
</div>

@push('scripts')
<script>
function carousel() {
    return {
        currentSlide: 0,
        totalSlides: {{ count($items) }},
        
        nextSlide() {
            this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
        },
        
        prevSlide() {
            this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
        },
        
        init() {
            // Auto slide every 5 seconds
            setInterval(() => {
                this.nextSlide();
            }, 5000);
        }
    }
}
</script>
@endpush