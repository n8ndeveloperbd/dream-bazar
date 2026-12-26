<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\Review;
use App\Models\Size;
use Illuminate\Support\Str;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class ProductsManager extends Component
{
    use WithPagination;

    #[Url(as: 'tab')]
    public string $tab = 'all';

    public string $search = '';

    // Product form
    public ?int $editingProductId = null;
    public string $prodNameBn = '';
    public string $prodNameEn = '';
    public string $prodSku = '';
    public ?int $prodCategoryId = null;
    public ?int $prodBrandId = null;
    public int $prodPrice = 0;
    public int $prodOldPrice = 0;
    public int $prodCostPrice = 0;
    public int $prodStock = 10;
    public string $prodImage = 'images/prod-earbuds.jpg';
    public string $prodDescBn = '';
    public string $prodDescEn = '';
    public bool $prodActive = true;
    public bool $prodFeatured = false;

    // Category form
    public string $catNameBn = '';
    public string $catNameEn = '';
    public ?int $catParentId = null;

    // Brand / Color / Size forms
    public string $brandName = '';
    public string $colorName = '';
    public string $colorHex = '#164B35';
    public string $sizeName = '';
    public int $sizeSort = 0;

    public function mount(string $initialTab = 'all'): void
    {
        $this->tab = request()->query('tab', $initialTab);
        $this->prodCategoryId = Category::value('id');
    }

    public function setTab(string $tab): void
    {
        $this->tab = $tab;
        $this->resetPage();
    }

    public function editProduct(int $id): void
    {
        abort_unless(auth()->user()?->hasPermission('products.manage'), 403);
        $p = Product::findOrFail($id);
        $this->editingProductId = $p->id;
        $this->prodNameBn = $p->name_bn;
        $this->prodNameEn = $p->name_en;
        $this->prodSku = $p->sku;
        $this->prodCategoryId = $p->category_id;
        $this->prodBrandId = $p->brand_id;
        $this->prodPrice = (int) $p->price;
        $this->prodOldPrice = (int) ($p->old_price ?? 0);
        $this->prodCostPrice = (int) $p->cost_price;
        $this->prodStock = (int) $p->stock_quantity;
        $this->prodImage = $p->primary_image;
        $this->prodDescBn = (string) ($p->description_bn ?? '');
        $this->prodDescEn = (string) ($p->description_en ?? '');
        $this->prodActive = (bool) $p->is_active;
        $this->prodFeatured = (bool) $p->is_featured;
        $this->tab = 'add';
    }

    public function saveProduct(): void
    {
        abort_unless(auth()->user()?->hasPermission('products.manage'), 403);
        $this->validate([
            'prodNameBn' => ['required', 'string', 'max:255'],
            'prodNameEn' => ['required', 'string', 'max:255'],
            'prodSku' => ['required', 'string', 'max:80'],
            'prodCategoryId' => ['required', 'exists:categories,id'],
            'prodPrice' => ['required', 'integer', 'min:1'],
            'prodStock' => ['required', 'integer', 'min:0'],
        ]);

        $data = [
            'name_bn' => $this->prodNameBn,
            'name_en' => $this->prodNameEn,
            'sku' => $this->prodSku,
            'slug' => Str::slug($this->prodNameEn).'-'.($this->editingProductId ?? random_int(100, 999)),
            'category_id' => $this->prodCategoryId,
            'brand_id' => $this->prodBrandId ?: null,
            'price' => $this->prodPrice,
            'old_price' => $this->prodOldPrice ?: null,
            'cost_price' => $this->prodCostPrice,
            'stock_quantity' => $this->prodStock,
            'primary_image' => $this->prodImage ?: 'images/prod-earbuds.jpg',
            'description_bn' => $this->prodDescBn ?: null,
            'description_en' => $this->prodDescEn ?: null,
            'is_active' => $this->prodActive,
            'is_featured' => $this->prodFeatured,
        ];

        if ($this->editingProductId) {
            $p = Product::findOrFail($this->editingProductId);
            $p->update($data);
            AuditLog::record('product.updated', $p);
            session()->flash('msg', 'Product updated.');
        } else {
            $p = Product::create($data);
            AuditLog::record('product.created', $p);
            session()->flash('msg', 'Product created.');
        }

        $this->reset(['editingProductId', 'prodNameBn', 'prodNameEn', 'prodSku', 'prodDescBn', 'prodDescEn']);
        $this->prodPrice = 0;
        $this->prodOldPrice = 0;
        $this->prodCostPrice = 0;
        $this->prodStock = 10;
        $this->tab = 'all';
    }

    public function deleteProduct(int $id): void
    {
        abort_unless(auth()->user()?->hasPermission('products.manage'), 403);
        Product::whereKey($id)->delete();
        session()->flash('msg', 'Product deleted.');
    }

    public function saveCategory(string $level = 'root'): void
    {
        abort_unless(auth()->user()?->hasPermission('products.manage'), 403);
        $this->validate(['catNameBn' => ['required', 'string', 'max:160'], 'catNameEn' => ['required', 'string', 'max:160']]);
        Category::create([
            'name_bn' => $this->catNameBn,
            'name_en' => $this->catNameEn,
            'slug' => Str::slug($this->catNameEn).'-'.random_int(10, 99),
            'parent_id' => $level === 'root' ? null : $this->catParentId,
            'is_active' => true,
        ]);
        $this->reset(['catNameBn', 'catNameEn', 'catParentId']);
        session()->flash('msg', 'Category saved.');
    }

    public function deleteCategory(int $id): void
    {
        abort_unless(auth()->user()?->hasPermission('products.manage'), 403);
        Category::whereKey($id)->delete();
    }

    public function saveBrand(): void
    {
        abort_unless(auth()->user()?->hasPermission('products.manage'), 403);
        $this->validate(['brandName' => ['required', 'string', 'max:120']]);
        Brand::create(['name' => $this->brandName, 'slug' => Str::slug($this->brandName).'-'.random_int(10, 99), 'is_active' => true]);
        $this->reset('brandName');
        session()->flash('msg', 'Brand added.');
    }

    public function deleteBrand(int $id): void
    {
        abort_unless(auth()->user()?->hasPermission('products.manage'), 403);
        Brand::whereKey($id)->delete();
    }

    public function saveColor(): void
    {
        abort_unless(auth()->user()?->hasPermission('products.manage'), 403);
        $this->validate(['colorName' => ['required', 'string', 'max:80'], 'colorHex' => ['required', 'string', 'max:20']]);
        Color::create(['name' => $this->colorName, 'hex' => $this->colorHex, 'is_active' => true]);
        $this->reset('colorName');
        session()->flash('msg', 'Color added.');
    }

    public function deleteColor(int $id): void
    {
        abort_unless(auth()->user()?->hasPermission('products.manage'), 403);
        Color::whereKey($id)->delete();
    }

    public function saveSize(): void
    {
        abort_unless(auth()->user()?->hasPermission('products.manage'), 403);
        $this->validate(['sizeName' => ['required', 'string', 'max:60']]);
        Size::create(['name' => $this->sizeName, 'sort_order' => $this->sizeSort, 'is_active' => true]);
        $this->reset(['sizeName', 'sizeSort']);
        session()->flash('msg', 'Size added.');
    }

    public function deleteSize(int $id): void
    {
        abort_unless(auth()->user()?->hasPermission('products.manage'), 403);
        Size::whereKey($id)->delete();
    }

    public function moderateReview(int $id, string $status): void
    {
        abort_unless(auth()->user()?->hasPermission('reviews.moderate'), 403);
        if (! in_array($status, ['approved', 'rejected'], true)) {
            return;
        }
        Review::whereKey($id)->update(['status' => $status]);
        session()->flash('msg', "Review marked as {$status}.");
    }

    public function deleteReview(int $id): void
    {
        abort_unless(auth()->user()?->hasPermission('reviews.moderate'), 403);
        Review::whereKey($id)->delete();
    }

    public function render()
    {
        $productsQuery = Product::with(['category:id,name_en,name_bn', 'brand:id,name'])->latest();
        if ($this->search !== '') {
            $term = '%'.trim($this->search).'%';
            $productsQuery->where(fn ($q) => $q->where('name_en', 'like', $term)->orWhere('name_bn', 'like', $term)->orWhere('sku', 'like', $term));
        }

        $rootCategories = Category::whereNull('parent_id')->orderBy('sort_order')->get();
        $subCategories = Category::with('parent:id,name_en')->whereIn('parent_id', $rootCategories->pluck('id'))->get();
        $childCategories = Category::with('parent:id,name_en')->whereIn('parent_id', $subCategories->pluck('id'))->get();

        return view('livewire.admin.products-manager', [
            'products' => $productsQuery->paginate(12),
            'allCategories' => Category::orderBy('name_en')->get(),
            'rootCategories' => $rootCategories,
            'subCategories' => $subCategories,
            'childCategories' => $childCategories,
            'brands' => Brand::latest()->get(),
            'colors' => Color::latest()->get(),
            'sizes' => Size::orderBy('sort_order')->get(),
            'reviews' => Review::with('product:id,name_en,name_bn')->latest()->get(),
        ]);
    }
}
