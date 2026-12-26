@props([
    'title',
    'description' => null,
    'icon' => 'boxes',
])

<div class="rounded-2xl border border-dashed border-gray-300 bg-white py-12 px-6 text-center">
    <div class="w-12 h-12 rounded-2xl bg-[#F7F8F6] text-[#164B35] flex items-center justify-center mx-auto mb-3">
        <i data-lucide="{{ $icon }}" class="w-6 h-6"></i>
    </div>
    <h3 class="text-base font-bold text-[#202820]">{{ $title }}</h3>
    @if($description)
        <p class="text-sm text-[#777777] mt-1 max-w-md mx-auto">{{ $description }}</p>
    @endif
    @if(isset($actions))
        <div class="mt-4">{{ $actions }}</div>
    @endif
</div>
