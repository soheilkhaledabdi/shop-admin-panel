<?php

namespace App\Livewire\Products;

use App\Models\Category;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class Add extends Component
{
    use WithFileUploads;

    public $title;

    public $description;

    public $price;

    public $inventory;

    public $category_id;

    public $image;

    public $categories;

    public function mount(): void
    {
        $this->categories = Category::all();
    }

    public function render()
    {
        return view('livewire.products.add');
    }

    public function add()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'inventory' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'required|image|max:2048',
        ]);

        $path = storeUploadedFile($this->image, 'upload');

        auth()->user()->products()->create([
            'title' => $this->title,
            'slug' => Str::slug($this->title),
            'description' => $this->description,
            'price' => $this->price,
            'inventory' => $this->inventory,
            'category_id' => $this->category_id,
            'image' => $path,
        ]);

        return redirect()->route('admin.products');
    }
}
