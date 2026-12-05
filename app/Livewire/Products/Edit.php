<?php

namespace App\Livewire\Products;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads;

    public Product $product;

    public string $title = '';

    public string $description = '';

    public $price;

    public $inventory;

    public $category_id;

    public $image;

    public $categories;

    public function mount(Product $product): void
    {
        $this->product = $product;
        $this->title = $product->title;
        $this->description = (string) $product->description;
        $this->price = $product->price;
        $this->inventory = $product->inventory;
        $this->category_id = $product->category_id;
        $this->categories = Category::all();
    }

    public function render()
    {
        return view('livewire.products.edit');
    }

    public function update()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'inventory' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = [
            'title' => $this->title,
            'slug' => Str::slug($this->title),
            'description' => $this->description,
            'price' => $this->price,
            'inventory' => $this->inventory,
            'category_id' => $this->category_id,
        ];

        if ($this->image) {
            $data['image'] = storeUploadedFile($this->image, 'upload');
        }

        $this->product->update($data);

        return redirect()->route('admin.products');
    }
}
