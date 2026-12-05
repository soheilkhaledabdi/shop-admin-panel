<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0"><span class="text-muted fw-light">Banners /</span> Manage</h4>
        <button class="btn btn-primary" wire:click="create">Add banner</button>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <input type="text" class="form-control" placeholder="Search banners" wire:model.live.debounce.300ms="search">
        </div>
    </div>

    @if($showForm)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">{{ $editingId ? 'Edit banner' : 'New banner' }}</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Alt</label>
                    <input type="text" class="form-control" wire:model="alt">
                    @error('alt') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Link</label>
                    <input type="text" class="form-control" wire:model="link">
                    @error('link') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Expires at</label>
                    <input type="datetime-local" class="form-control" wire:model="expired_at">
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="is_enable" wire:model="is_enable">
                    <label class="form-check-label" for="is_enable">Enabled</label>
                </div>
                <div class="mb-3">
                    <label class="form-label">Image</label>
                    <input type="file" class="form-control" wire:model="banner">
                    @error('banner') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
                <button class="btn btn-primary" wire:click="save">Save</button>
                <button class="btn btn-outline-secondary" wire:click="$set('showForm', false)">Cancel</button>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
                <tr>
                    <th>Image</th>
                    <th>Alt</th>
                    <th>Link</th>
                    <th>Status</th>
                    <th>Expires</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($banners as $banner)
                    <tr>
                        <td>
                            <img src="{{ asset('storage/'.$banner->banner) }}" alt="{{ $banner->alt }}" style="width: 64px; height: 40px; object-fit: cover;">
                        </td>
                        <td>{{ $banner->alt }}</td>
                        <td>{{ $banner->link }}</td>
                        <td>
                            @if($banner->is_enable)
                                <span class="badge bg-label-success">Enabled</span>
                            @else
                                <span class="badge bg-label-secondary">Disabled</span>
                            @endif
                        </td>
                        <td>{{ $banner->expired_at }}</td>
                        <td class="d-flex gap-1">
                            <button class="btn btn-sm btn-outline-primary" wire:click="edit({{ $banner->id }})">Edit</button>
                            <button class="btn btn-sm btn-outline-warning" wire:click="toggle({{ $banner->id }})">Toggle</button>
                            <button class="btn btn-sm btn-outline-danger" wire:click="delete({{ $banner->id }})" wire:confirm="Delete banner?">Delete</button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body">
            {{ $banners->links() }}
        </div>
    </div>
</div>
