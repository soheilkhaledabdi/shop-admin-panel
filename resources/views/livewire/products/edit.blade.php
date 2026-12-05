<div>
    <div class="card mb-4">
        <h5 class="card-header">Edit product</h5>
        <div class="card-body">
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" wire:model="title">
                @error('title') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" rows="3" wire:model="description"></textarea>
            </div>

            <div class="mb-3">
                <label for="inventory" class="form-label">Inventory</label>
                <input class="form-control" type="number" id="inventory" wire:model="inventory">
                @error('inventory') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input class="form-control" type="number" id="price" wire:model="price">
                @error('price') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Image</label>
                <input class="form-control" type="file" id="image" wire:model="image">
                @error('image') <div class="text-danger small">{{ $message }}</div> @enderror
                @if($product->image)
                    <img class="mt-3" width="160" src="{{ asset('storage/'.$product->image) }}" alt="">
                @endif
            </div>

            <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                <select class="form-select" id="category" wire:model="category_id">
                    <option value="">Select one item</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <button type="button" class="btn btn-primary" wire:click="update">Update</button>
            <a href="{{ route('admin.products') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </div>
</div>
