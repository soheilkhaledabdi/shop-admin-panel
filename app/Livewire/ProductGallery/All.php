<?php

namespace App\Livewire\ProductGallery;

use App\Models\Product;
use App\Models\ProductGallery;
use Livewire\Attributes\On;
use Livewire\Component;

class All extends Component
{
    public $galleries;

    public Product $product;

    public function mount(): void
    {
        $this->galleries = $this->product->galleries;
    }

    public function render()
    {
        return view('livewire.product-gallery.all');
    }

    #[On('delete-prompt')]
    public function delete($id): void
    {
        ProductGallery::query()->whereKey($id)->delete();
        $this->dispatch('deleted');
        $this->refreshGalleries();
    }

    #[On('refresh-galleries')]
    public function refreshGalleries(): void
    {
        $this->galleries = $this->product->galleries()->get();
    }
}
