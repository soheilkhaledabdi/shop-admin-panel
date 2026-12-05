<div>
    <h4 class="fw-bold py-3 mb-4">Attributes & Variants</h4>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Create attribute</h5></div>
                <div class="card-body">
                    <div class="input-group">
                        <input class="form-control" placeholder="Color, Size, ..." wire:model="attributeTitle">
                        <button class="btn btn-primary" wire:click="createAttribute">Add</button>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Add value</h5></div>
                <div class="card-body">
                    <select class="form-select mb-2" wire:model="selectedAttributeId">
                        <option value="">Select attribute</option>
                        @foreach($attributes as $attribute)
                            <option value="{{ $attribute->id }}">{{ $attribute->title }}</option>
                        @endforeach
                    </select>
                    <div class="input-group">
                        <input class="form-control" placeholder="Red / XL" wire:model="valueText">
                        <button class="btn btn-primary" wire:click="addValue">Add value</button>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h5 class="mb-0">Attributes</h5></div>
                <div class="card-body">
                    @foreach($attributes as $attribute)
                        <div class="mb-3">
                            <strong>{{ $attribute->title }}</strong>
                            <div class="small text-muted">
                                {{ $attribute->values->pluck('value')->join(', ') ?: 'No values' }}
                            </div>
                        </div>
                    @endforeach
                    {{ $attributes->links() }}
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header"><h5 class="mb-0">Create product variant</h5></div>
                <div class="card-body">
                    <select class="form-select mb-2" wire:model="product_id">
                        <option value="">Select product</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->title }}</option>
                        @endforeach
                    </select>
                    <input class="form-control mb-2" placeholder="Variant name" wire:model="variant_name">
                    <input class="form-control mb-2" placeholder="SKU" wire:model="sku">
                    <input type="number" class="form-control mb-2" placeholder="Price (optional)" wire:model="variant_price">
                    <input type="number" class="form-control mb-2" placeholder="Inventory" wire:model="variant_inventory">
                    <button class="btn btn-primary" wire:click="createVariant">Save variant</button>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h5 class="mb-0">Recent variants</h5></div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                        <tr>
                            <th>SKU</th>
                            <th>Product</th>
                            <th>Name</th>
                            <th>Stock</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($variants as $variant)
                            <tr>
                                <td>{{ $variant->sku }}</td>
                                <td>{{ $variant->product?->title }}</td>
                                <td>{{ $variant->name }}</td>
                                <td>{{ $variant->inventory }}</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-danger" wire:click="deleteVariant({{ $variant->id }})">Delete</button>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
