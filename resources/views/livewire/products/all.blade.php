<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Products /</span> List of products</h4>
        <a href="{{ route('admin.products.add') }}" class="btn btn-primary">Add product</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <input type="text" class="form-control" placeholder="Search products" wire:model.live.debounce.300ms="search">
        </div>
    </div>

    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Price</th>
                        <th>Inventory</th>
                        <th>View</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @foreach($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td><img src="{{ asset('storage/'.$product->image) }}" alt="" style="width: 25px;"></td>
                        <td>{{ \Illuminate\Support\Str::limit($product->title, 30) }}</td>
                        <td>{{ $product->price }}$</td>
                        <td>{{ $product->inventory }}</td>
                        <td>{{ $product->view_count }}</td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="{{ route('admin.products.edit', $product) }}"><i class="bx bx-edit-alt me-1"></i> Edit</a>
                                    <a class="dropdown-item" wire:click="$dispatch('delete-prompt',{id : {{ $product->id }} })"><i class="bx bx-trash me-1"></i> Delete</a>
                                    <a class="dropdown-item" href="{{ route('admin.products.gallery', $product) }}"><i class="bx bx-image me-1"></i> Image Gallery</a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body">
            {{ $products->links() }}
        </div>
    </div>
</div>

<script>
    document.addEventListener('livewire:initialized', () => {
        @this.on('delete-prompt', (event) => {
            swal.fire({
                title: 'Are you sure?',
                text: 'You are about to delete this record, this action is irreversible',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                showCancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Delete it!',
            }).then((result) => {
                if (result.isConfirmed) {
                    @this.dispatch('deleted-prompt', {
                        id: event.id
                    })

                    @this.on('deleted', () => {
                        Swal.fire({
                            position: "top-end",
                            icon: "success",
                            title: "Deleted , Your record has been deleted",
                            showConfirmButton: false,
                            timer: 1000
                        });
                    })
                    @this.dispatch('refresh-products');
                }
            })
        })
    })
</script>
