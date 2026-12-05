<?php

namespace App\Livewire\Products;

use App\Models\Product;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class All extends Component
{
    use WithPagination;

    public string $search = '';

    protected $paginationTheme = 'bootstrap';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $products = Product::query()
            ->when($this->search !== '', function ($query) {
                $query->where('title', 'like', '%'.$this->search.'%');
            })
            ->latest()
            ->paginate(12);

        return view('livewire.products.all', [
            'products' => $products,
        ]);
    }

    #[On('deleted-prompt')]
    public function delete($id): void
    {
        Product::query()->whereKey($id)->delete();
        $this->dispatch('deleted');
    }

    #[On('refresh-products')]
    public function refreshProducts(): void
    {
        $this->resetPage();
    }
}
