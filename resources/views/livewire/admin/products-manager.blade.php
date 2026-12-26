<div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-[#202820]">Products & Stock</h1>
            <p class="text-xs text-[#777777]">Full catalog management: products, 3-level categories, brands, colours, sizes, and reviews.</p>
        </div>
        <button type="button" wire:click="setTab('add')" class="h-10 px-4 rounded-xl bg-[#F58232] hover:bg-[#DE6F22] text-white text-sm font-bold cursor-pointer">+ Add Product</button>
    </div>

    @if(session('msg'))
        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">{{ session('msg') }}</div>
    @endif

    <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar pb-1">
        @foreach([
            'all' => 'All Products',
            'add' => 'Add / Edit Product',
            'categories' => 'Categories',
            'subcategories' => 'Sub-category',
            'child-categories' => 'Child Category',
            'brands' => 'Brands',
            'colors' => 'Colours',
            'sizes' => 'Sizes',
            'reviews' => 'Reviews',
        ] as $k => $lbl)
            <button type="button" wire:click="setTab('{{ $k }}')" class="shrink-0 h-8.5 px-3 rounded-full text-xs font-semibold border cursor-pointer {{ $tab === $k ? 'bg-[#103A2A] border-[#103A2A] text-white' : 'bg-white border-gray-200' }}">{{ $lbl }}</button>
        @endforeach
    </div>

    @if($tab === 'all')
        <div class="bg-white rounded-2xl border border-gray-200 p-3.5">
            <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search by name or SKU..." class="w-full max-w-md h-9 px-3 rounded-lg bg-[#F7F8F6] border border-gray-200 text-sm">
        </div>
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-[#F7F8F6] text-[#777777] text-xs uppercase"><tr><th class="px-5 py-3">Product</th><th class="px-5 py-3">SKU</th><th class="px-5 py-3">Category</th><th class="px-5 py-3">Price</th><th class="px-5 py-3">Stock</th><th class="px-5 py-3 text-right">Action</th></tr></thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($products as $p)
                            <tr>
                                <td class="px-5 py-3 flex items-center gap-3">
                                    <img src="{{ asset($p->primary_image) }}" alt="" class="w-9 h-9 rounded-lg object-cover bg-[#F7F8F6]">
                                    <div>
                                        <div class="font-bold text-[#202820]">{{ $p->name_en }}</div>
                                        <div class="text-xs text-[#777777]">{{ $p->name_bn }}</div>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-xs">{{ $p->sku }}</td>
                                <td class="px-5 py-3 text-xs">{{ $p->category?->name_en ?? '—' }}</td>
                                <td class="px-5 py-3 font-bold text-[#164B35]">৳{{ number_format($p->price) }}</td>
                                <td class="px-5 py-3"><span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $p->stock_quantity > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">{{ $p->stock_quantity }}</span></td>
                                <td class="px-5 py-3 text-right space-x-2 whitespace-nowrap">
                                    <button type="button" wire:click="editProduct({{ $p->id }})" class="text-[#164B35] text-xs font-bold hover:underline cursor-pointer">Edit</button>
                                    <button type="button" wire:click="deleteProduct({{ $p->id }})" class="text-red-600 text-xs font-bold hover:underline cursor-pointer">Delete</button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-10 text-center text-[#777777]">No products found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($products->hasPages())<div class="p-3 border-t border-gray-100">{{ $products->links() }}</div>@endif
        </div>
    @elseif($tab === 'add')
        <form wire:submit="saveProduct" class="bg-white rounded-2xl border border-gray-200 p-6 max-w-3xl space-y-4">
            <h2 class="font-bold text-base">{{ $editingProductId ? 'Edit Product' : 'Add New Product' }}</h2>
            <div class="grid sm:grid-cols-2 gap-3">
                <div><label class="block text-xs font-bold mb-1">Product Name (Bengali) *</label><input type="text" wire:model="prodNameBn" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
                <div><label class="block text-xs font-bold mb-1">Product Name (English) *</label><input type="text" wire:model="prodNameEn" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
                <div><label class="block text-xs font-bold mb-1">SKU *</label><input type="text" wire:model="prodSku" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
                <div>
                    <label class="block text-xs font-bold mb-1">Category *</label>
                    <select wire:model="prodCategoryId" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
                        @foreach($allCategories as $c)<option value="{{ $c->id }}">{{ $c->name_en }}</option>@endforeach
                    </select>
                </div>
                <div><label class="block text-xs font-bold mb-1">Sale Price (৳) *</label><input type="number" wire:model="prodPrice" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
                <div><label class="block text-xs font-bold mb-1">Regular Price (৳)</label><input type="number" wire:model="prodOldPrice" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
                <div><label class="block text-xs font-bold mb-1">Cost Price (৳)</label><input type="number" wire:model="prodCostPrice" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
                <div><label class="block text-xs font-bold mb-1">Stock Quantity *</label><input type="number" wire:model="prodStock" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
                <div>
                    <label class="block text-xs font-bold mb-1">Brand</label>
                    <select wire:model="prodBrandId" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
                        <option value="">None</option>
                        @foreach($brands as $b)<option value="{{ $b->id }}">{{ $b->name }}</option>@endforeach
                    </select>
                </div>
                <div><label class="block text-xs font-bold mb-1">Image Path</label><input type="text" wire:model="prodImage" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            </div>
            <div class="flex gap-4 text-sm">
                <label class="flex items-center gap-2"><input type="checkbox" wire:model="prodActive" class="accent-[#164B35]"> Active</label>
                <label class="flex items-center gap-2"><input type="checkbox" wire:model="prodFeatured" class="accent-[#164B35]"> Featured</label>
            </div>
            <button type="submit" class="h-10 px-6 rounded-xl bg-[#164B35] text-white text-sm font-bold cursor-pointer">Save Product</button>
        </form>
    @elseif(in_array($tab, ['categories', 'subcategories', 'child-categories'], true))
        @php
            $level = $tab === 'categories' ? 'root' : ($tab === 'subcategories' ? 'sub' : 'child');
            $parentPool = $tab === 'subcategories' ? $rootCategories : $subCategories;
            $rows = $tab === 'categories' ? $rootCategories : ($tab === 'subcategories' ? $subCategories : $childCategories);
        @endphp
        <form wire:submit="saveCategory('{{ $level }}')" class="bg-white rounded-2xl border border-gray-200 p-5 grid sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-3"><label class="block text-xs font-bold mb-1">Name (BN)</label><input type="text" wire:model="catNameBn" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            <div class="sm:col-span-3"><label class="block text-xs font-bold mb-1">Name (EN)</label><input type="text" wire:model="catNameEn" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm"></div>
            @if($level !== 'root')
                <div class="sm:col-span-4">
                    <label class="block text-xs font-bold mb-1">Parent Category</label>
                    <select wire:model="catParentId" class="w-full h-10 px-3 rounded-xl border border-gray-300 text-sm">
                        <option value="">Select parent...</option>
                        @foreach($parentPool as $pc)<option value="{{ $pc->id }}">{{ $pc->name_en }}</option>@endforeach
                    </select>
                </div>
            @endif
            <button type="submit" class="sm:col-span-2 h-10 rounded-xl bg-[#F58232] text-white text-sm font-bold cursor-pointer">Save</button>
        </form>
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#F7F8F6] text-[#777777] text-xs uppercase"><tr><th class="px-5 py-3">Name (EN)</th><th class="px-5 py-3">Name (BN)</th><th class="px-5 py-3">Slug</th><th class="px-5 py-3 text-right">Action</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($rows as $cat)
                        <tr>
                            <td class="px-5 py-3 font-semibold">{{ $cat->name_en }}</td>
                            <td class="px-5 py-3">{{ $cat->name_bn }}</td>
                            <td class="px-5 py-3 text-[#777777]">{{ $cat->slug }}</td>
                            <td class="px-5 py-3 text-right"><button type="button" wire:click="deleteCategory({{ $cat->id }})" class="text-red-600 text-xs font-semibold hover:underline cursor-pointer">Delete</button></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-[#777777]">No records in this level yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @elseif($tab === 'brands')
        <form wire:submit="saveBrand" class="bg-white rounded-2xl border border-gray-200 p-5 flex gap-3"><input type="text" wire:model="brandName" placeholder="Brand name" class="flex-1 h-10 px-3 rounded-xl border border-gray-300 text-sm"><button type="submit" class="h-10 px-5 rounded-xl bg-[#164B35] text-white text-sm font-bold cursor-pointer">Add Brand</button></form>
        <div class="bg-white rounded-2xl border border-gray-200 divide-y divide-gray-100">@forelse($brands as $b)<div class="px-5 py-3 flex justify-between text-sm"><span class="font-semibold">{{ $b->name }}</span><button type="button" wire:click="deleteBrand({{ $b->id }})" class="text-red-600 text-xs font-bold cursor-pointer">Delete</button></div>@empty<div class="p-8 text-center text-[#777777] text-sm">No brands added yet.</div>@endforelse</div>
    @elseif($tab === 'colors')
        <form wire:submit="saveColor" class="bg-white rounded-2xl border border-gray-200 p-5 flex flex-wrap gap-3"><input type="text" wire:model="colorName" placeholder="Colour name" class="flex-1 h-10 px-3 rounded-xl border border-gray-300 text-sm"><input type="color" wire:model="colorHex" class="h-10 w-16 rounded-lg border border-gray-300"><button type="submit" class="h-10 px-5 rounded-xl bg-[#164B35] text-white text-sm font-bold cursor-pointer">Add Colour</button></form>
        <div class="bg-white rounded-2xl border border-gray-200 divide-y divide-gray-100">@forelse($colors as $c)<div class="px-5 py-3 flex justify-between items-center text-sm"><span class="flex items-center gap-2 font-semibold"><span class="w-5 h-5 rounded-full border" style="background:{{ $c->hex }}"></span>{{ $c->name }} ({{ $c->hex }})</span><button type="button" wire:click="deleteColor({{ $c->id }})" class="text-red-600 text-xs font-bold cursor-pointer">Delete</button></div>@empty<div class="p-8 text-center text-[#777777] text-sm">No colours added yet.</div>@endforelse</div>
    @elseif($tab === 'sizes')
        <form wire:submit="saveSize" class="bg-white rounded-2xl border border-gray-200 p-5 flex flex-wrap gap-3"><input type="text" wire:model="sizeName" placeholder="Size (e.g. M, L, XL, 42)" class="flex-1 h-10 px-3 rounded-xl border border-gray-300 text-sm"><input type="number" wire:model="sizeSort" placeholder="Sort" class="w-24 h-10 px-3 rounded-xl border border-gray-300 text-sm"><button type="submit" class="h-10 px-5 rounded-xl bg-[#164B35] text-white text-sm font-bold cursor-pointer">Add Size</button></form>
        <div class="bg-white rounded-2xl border border-gray-200 divide-y divide-gray-100">@forelse($sizes as $s)<div class="px-5 py-3 flex justify-between text-sm"><span class="font-semibold">{{ $s->name }}</span><button type="button" wire:click="deleteSize({{ $s->id }})" class="text-red-600 text-xs font-bold cursor-pointer">Delete</button></div>@empty<div class="p-8 text-center text-[#777777] text-sm">No sizes added yet.</div>@endforelse</div>
    @else
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#F7F8F6] text-[#777777] text-xs uppercase"><tr><th class="px-5 py-3">Customer</th><th class="px-5 py-3">Product</th><th class="px-5 py-3">Rating</th><th class="px-5 py-3">Comment</th><th class="px-5 py-3">Status</th><th class="px-5 py-3 text-right">Action</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($reviews as $r)
                        <tr>
                            <td class="px-5 py-3 font-semibold">{{ $r->customer_name }}</td>
                            <td class="px-5 py-3 text-xs">{{ $r->product?->name_en }}</td>
                            <td class="px-5 py-3 text-amber-500">{{ str_repeat('★', $r->rating) }}</td>
                            <td class="px-5 py-3 text-xs max-w-xs">{{ $r->comment }}</td>
                            <td class="px-5 py-3 uppercase text-xs font-bold">{{ $r->status }}</td>
                            <td class="px-5 py-3 text-right space-x-2 whitespace-nowrap">
                                <button type="button" wire:click="moderateReview({{ $r->id }}, 'approved')" class="text-emerald-700 text-xs font-bold cursor-pointer">Approve</button>
                                <button type="button" wire:click="moderateReview({{ $r->id }}, 'rejected')" class="text-amber-700 text-xs font-bold cursor-pointer">Reject</button>
                                <button type="button" wire:click="deleteReview({{ $r->id }})" class="text-red-600 text-xs font-bold cursor-pointer">Delete</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-[#777777]">No reviews yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>
