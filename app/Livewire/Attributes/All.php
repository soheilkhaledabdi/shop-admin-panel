<?php

namespace App\Livewire\Attributes;

use App\Models\Attribute;
use App\Models\AttributeValues;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class All extends Component
{
    use WithPagination;

    public string $attributeTitle = '';

    public string $valueText = '';

    public ?int $selectedAttributeId = null;

    public ?int $product_id = null;

    public string $variant_name = '';

    public string $sku = '';

    public $variant_price = null;

    public int $variant_inventory = 0;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        return view('livewire.attributes.all', [
            'attributes' => Attribute::query()->with('values')->latest()->paginate(10),
            'products' => Product::query()->select('id', 'title')->orderBy('title')->get(),
            'variants' => ProductVariant::query()->with('product')->latest()->limit(20)->get(),
        ]);
    }

    public function createAttribute(): void
    {
        $this->validate(['attributeTitle' => 'required|string|max:255']);

        Attribute::query()->create(['title' => $this->attributeTitle]);
        $this->attributeTitle = '';
    }

    public function addValue(): void
    {
        $this->validate([
            'selectedAttributeId' => 'required|exists:attributes,id',
            'valueText' => 'required|string|max:255',
        ]);

        AttributeValues::query()->create([
            'attribute_id' => $this->selectedAttributeId,
            'value' => $this->valueText,
        ]);

        $this->valueText = '';
    }

    public function createVariant(): void
    {
        $this->validate([
            'product_id' => 'required|exists:products,id',
            'variant_name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:product_variants,sku',
            'variant_price' => 'nullable|integer|min:0',
            'variant_inventory' => 'required|integer|min:0',
        ]);

        ProductVariant::query()->create([
            'product_id' => $this->product_id,
            'name' => $this->variant_name,
            'sku' => $this->sku ?: Str::upper(Str::random(8)),
            'price' => $this->variant_price,
            'inventory' => $this->variant_inventory,
        ]);

        $this->variant_name = '';
        $this->sku = '';
        $this->variant_price = null;
        $this->variant_inventory = 0;
    }

    public function deleteVariant(int $id): void
    {
        ProductVariant::query()->whereKey($id)->delete();
    }
}
