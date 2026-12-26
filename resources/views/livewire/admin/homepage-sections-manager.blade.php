<div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-[#202820]">Homepage Sections Manager</h1>
            <p class="text-xs text-[#777777]">Reorder, publish/hide, and edit Bengali/English titles for every homepage product collection — changes go live immediately.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ url('/?preview=1') }}" target="_blank" class="h-9 px-4 rounded-xl bg-[#164B35] text-white text-xs font-bold inline-flex items-center gap-1.5">
                <i data-lucide="eye" class="w-4 h-4"></i>
                <span>Preview Storefront</span>
            </a>
        </div>
    </div>

    @if(session('msg'))
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('msg') }}</div>
    @endif

    <div class="bg-white rounded-2xl border border-gray-200 divide-y divide-gray-100 overflow-hidden">
        @foreach($sections as $idx => $section)
            <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded bg-[#F7F8F6] border border-gray-200 text-[11px] font-bold">#{{ $idx + 1 }}</span>
                        <span class="font-bold text-[#202820]">{{ $section->title_bn }}</span>
                        <span class="text-xs text-[#777777]">({{ $section->title_en }})</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $section->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $section->is_active ? 'Published' : 'Hidden' }}
                        </span>
                    </div>
                    <div class="text-xs text-[#777777]">{{ $section->subtitle_bn }}</div>
                </div>

                <div class="flex items-center gap-1.5 shrink-0">
                    <button type="button" wire:click="moveUp({{ $section->id }})" class="h-8 px-2.5 rounded-lg border border-gray-200 text-xs font-bold hover:bg-[#F7F8F6] cursor-pointer" title="Move Up">↑</button>
                    <button type="button" wire:click="moveDown({{ $section->id }})" class="h-8 px-2.5 rounded-lg border border-gray-200 text-xs font-bold hover:bg-[#F7F8F6] cursor-pointer" title="Move Down">↓</button>
                    <button type="button" wire:click="toggleActive({{ $section->id }})" class="h-8 px-3 rounded-lg border border-gray-200 text-xs font-bold hover:bg-[#F7F8F6] cursor-pointer">
                        {{ $section->is_active ? 'Hide' : 'Publish' }}
                    </button>
                    <button type="button" wire:click="editSection({{ $section->id }})" class="h-8 px-3 rounded-lg bg-[#F58232] text-white text-xs font-bold cursor-pointer">Edit</button>
                </div>
            </div>
        @endforeach
    </div>

    @if($editingId)
        <form wire:submit="saveSection" class="bg-white rounded-2xl border border-gray-200 p-6 max-w-2xl space-y-4">
            <h2 class="font-bold text-base">Edit Section Content</h2>
            <div class="grid sm:grid-cols-2 gap-3">
                <div><label class="block text-xs font-bold mb-1">Title (Bengali) *</label><input type="text" wire:model="titleBn" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
                <div><label class="block text-xs font-bold mb-1">Title (English) *</label><input type="text" wire:model="titleEn" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
                <div><label class="block text-xs font-bold mb-1">Subtitle (Bengali)</label><input type="text" wire:model="subtitleBn" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
                <div><label class="block text-xs font-bold mb-1">Subtitle (English)</label><input type="text" wire:model="subtitleEn" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
                <div><label class="block text-xs font-bold mb-1">Badge (Bengali)</label><input type="text" wire:model="badgeBn" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
                <div><label class="block text-xs font-bold mb-1">Badge (English)</label><input type="text" wire:model="badgeEn" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
                <div class="sm:col-span-2"><label class="block text-xs font-bold mb-1">View All URL</label><input type="text" wire:model="viewAllUrl" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="h-10 px-5 rounded-xl bg-[#164B35] text-white text-sm font-bold cursor-pointer">Save & Publish</button>
                <button type="button" wire:click="$set('editingId', null)" class="h-10 px-4 rounded-xl border border-gray-300 text-sm font-semibold cursor-pointer">Cancel</button>
            </div>
        </form>
    @endif
</div>
