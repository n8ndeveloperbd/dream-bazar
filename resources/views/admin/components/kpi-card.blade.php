@props([
    'label',
    'value',
    'icon' => 'bar-chart-3',
    'hint' => null,
    'accent' => 'green',
])

@php
    $iconWrap = match($accent) {
        'orange' => 'bg-[#F58232]/12 text-[#F58232]',
        'blue' => 'bg-blue-50 text-blue-700',
        'red' => 'bg-red-50 text-red-600',
        default => 'bg-[#164B35]/10 text-[#164B35]',
    };
@endphp

<div class="bg-white rounded-2xl border border-gray-200/85 p-4 sm:p-5 flex items-start justify-between gap-3">
    <div class="min-w-0">
        <div class="text-xs font-semibold text-[#777777] truncate">{{ $label }}</div>
        <div class="text-2xl font-bold text-[#202820] mt-1 tracking-tight">{{ $value }}</div>
        @if($hint)
            <div class="text-[11px] text-[#777777] mt-1">{{ $hint }}</div>
        @endif
    </div>
    <div class="w-10 h-10 rounded-xl {{ $iconWrap }} flex items-center justify-center shrink-0">
        <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
    </div>
</div>
