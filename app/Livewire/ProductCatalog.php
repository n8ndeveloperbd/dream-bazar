<?php

namespace App\Livewire;

use App\Services\StorefrontCatalogService;
use Livewire\Attributes\Url;
use Livewire\Component;

class ProductCatalog extends Component
{
    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'category')]
    public string $category = '';

    #[Url(as: 'collection')]
    public string $collection = '';

    #[Url(as: 'sort')]
    public string $sort = 'newest';

    #[Url(as: 'min_price')]
    public ?string $minPrice = null;

    #[Url(as: 'max_price')]
    public ?string $maxPrice = null;

    #[Url(as: 'rating')]
    public string $minRating = '';

    #[Url(as: 'in_stock')]
    public bool $inStockOnly = false;

    public bool $mobileFiltersOpen = false;

    public function clearFilters(): void
    {
        $this->reset(['search', 'category', 'collection', 'minPrice', 'maxPrice', 'minRating', 'inStockOnly']);
        $this->sort = 'newest';
        $this->mobileFiltersOpen = false;
    }

    public function render()
    {
        $items = StorefrontCatalogService::activeProducts();

        if ($this->search !== '') {
            $term = mb_strtolower(trim($this->search));
            $items = $items->filter(fn (array $p) => str_contains(mb_strtolower($p['name_bn']), $term)
                || str_contains(mb_strtolower($p['name_en']), $term)
                || str_contains(mb_strtolower($p['sku']), $term)
                || str_contains(mb_strtolower($p['category']), $term));
        }

        if ($this->category !== '') {
            $items = $items->filter(fn (array $p) => $p['category'] === $this->category);
        }

        if ($this->collection !== '') {
            $items = $items->filter(fn (array $p) => in_array($this->collection, $p['collections'], true));
        }

        if ($this->minPrice !== null && $this->minPrice !== '' && is_numeric($this->minPrice)) {
            $items = $items->filter(fn (array $p) => (int) $p['price'] >= (int) $this->minPrice);
        }

        if ($this->maxPrice !== null && $this->maxPrice !== '' && is_numeric($this->maxPrice)) {
            $items = $items->filter(fn (array $p) => (int) $p['price'] <= (int) $this->maxPrice);
        }

        if ($this->minRating !== '' && is_numeric($this->minRating)) {
            $items = $items->filter(fn (array $p) => (float) $p['rating'] >= (float) $this->minRating);
        }

        if ($this->inStockOnly) {
            $items = $items->filter(fn (array $p) => $p['in_stock']);
        }

        $items = match ($this->sort) {
            'popular' => $items->sortByDesc('sold'),
            'price_asc' => $items->sortBy('price'),
            'price_desc' => $items->sortByDesc('price'),
            'discount_desc' => $items->sortByDesc('discount_percent'),
            default => $items->sortByDesc('created_at'),
        };

        $activeFilterCount = collect([
            $this->search !== '',
            $this->category !== '',
            $this->collection !== '',
            $this->minPrice !== null && $this->minPrice !== '',
            $this->maxPrice !== null && $this->maxPrice !== '',
            $this->minRating !== '',
            $this->inStockOnly,
        ])->filter()->count();

        return view('livewire.product-catalog', [
            'products' => $items->values(),
            'categories' => StorefrontCatalogService::categories(),
            'activeFilterCount' => $activeFilterCount,
            'currentCategory' => $this->category !== '' ? StorefrontCatalogService::categoryBySlug($this->category) : null,
        ]);
    }
}
