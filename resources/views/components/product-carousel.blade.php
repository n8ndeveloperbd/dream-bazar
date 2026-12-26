@props([
    'title',
    'subtitle' => null,
    'viewAllUrl' => null,
    'products' => [],
    'badge' => null,
    'sectionId' => 'section',
])

@php
    $isEn = app()->getLocale() === 'en';
@endphp

<section
    id="{{ $sectionId }}"
    class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-7 sm:py-10"
    x-data="{
        scrollByCard(dir) {
            const track = this.$refs.track;
            if (!track) return;
            const step = Math.max(260, track.clientWidth * 0.72);
            track.scrollBy({ left: dir * step, behavior: 'smooth' });
        }
    }"
>
    <div class="flex items-end justify-between gap-4 mb-5">
        <div>
            @if($badge)
                <span class="inline-flex items-center gap-1 text-[11px] font-bold uppercase tracking-wider text-[#F58232] mb-1">
                    {{ $badge }}
                </span>
            @endif
            <h2 class="text-xl sm:text-2xl font-bold text-[#202820] tracking-tight">{{ $title }}</h2>
            @if($subtitle)
                <p class="text-xs sm:text-sm text-[#777777] mt-0.5">{{ $subtitle }}</p>
            @endif
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <div class="hidden sm:flex items-center gap-1.5">
                <button
                    type="button"
                    @click="scrollByCard(-1)"
                    class="w-8 h-8 rounded-full border border-gray-200 bg-white hover:bg-[#164B35] hover:border-[#164B35] hover:text-white text-[#202820] flex items-center justify-center transition-colors cursor-pointer"
                    aria-label="{{ $isEn ? 'Previous products' : 'আগের পণ্য' }}"
                >
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                </button>
                <button
                    type="button"
                    @click="scrollByCard(1)"
                    class="w-8 h-8 rounded-full border border-gray-200 bg-white hover:bg-[#164B35] hover:border-[#164B35] hover:text-white text-[#202820] flex items-center justify-center transition-colors cursor-pointer"
                    aria-label="{{ $isEn ? 'Next products' : 'পরের পণ্য' }}"
                >
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                </button>
            </div>

            @if($viewAllUrl)
                <a
                    href="{{ $viewAllUrl }}"
                    class="inline-flex items-center gap-1 text-xs sm:text-sm font-semibold text-[#164B35] hover:text-[#F58232] transition-colors whitespace-nowrap"
                >
                    <span>{{ $isEn ? 'View All' : 'সব দেখুন' }}</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            @endif
        </div>
    </div>

    <div
        x-ref="track"
        class="flex gap-3 sm:gap-4 overflow-x-auto no-scrollbar snap-x snap-mandatory pb-2 -mx-1 px-1"
    >
        @foreach($products as $product)
            <div class="w-[172px] sm:w-[228px] lg:w-[238px] shrink-0 snap-start">
                <x-product-card :product="$product" />
            </div>
        @endforeach
    </div>
</section>
