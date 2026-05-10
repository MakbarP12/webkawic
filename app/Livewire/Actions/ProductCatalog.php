<?php

namespace App\Livewire\Actions;

use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class ProductCatalog extends Component
{
    use WithPagination;

    public $search = '';
    public $category = '';
    public $sortBy = 'latest';
    public $perPage = 12;

    protected $queryString = [
        'search' => ['except' => ''],
        'category' => ['except' => ''],
        'sortBy' => ['except' => 'latest']
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategory()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Product::query()
            ->with(['primaryImage', 'availableAccounts', 'category'])
            ->where('status', 'active');

        // Search filter
        if ($this->search) {
            $query->where(function($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        // Category filter
        if ($this->category) {
            $query->whereHas('category', function($q) {
                $q->where('slug', $this->category);
            });
        }

        // Sorting
        switch ($this->sortBy) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                $query->withCount('transactions')->orderBy('transactions_count', 'desc');
                break;
            default:
                $query->latest();
        }

        $products = $query->paginate($this->perPage);
        $categories = \App\Models\Category::where('is_active', true)->orderBy('order')->pluck('name', 'slug');

        return view('livewire.product-catalog', [
            'products' => $products,
            'categories' => $categories
        ]);
    }
}