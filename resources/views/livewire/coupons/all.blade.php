<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Coupons</h4>
        <button class="btn btn-primary" wire:click="create">Add coupon</button>
    </div>

    @if($showForm)
        <div class="card mb-4">
            <div class="card-body row g-3">
                <div class="col-md-3">
                    <label class="form-label">Code</label>
                    <input class="form-control" wire:model="code">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Type</label>
                    <select class="form-select" wire:model="type">
                        <option value="percent">Percent</option>
                        <option value="fixed">Fixed</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Value</label>
                    <input type="number" class="form-control" wire:model="value">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Min order</label>
                    <input type="number" class="form-control" wire:model="min_order_amount">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Max uses</label>
                    <input type="number" class="form-control" wire:model="max_uses">
                </div>
                <div class="col-md-3 form-check mt-4">
                    <input type="checkbox" class="form-check-input" id="coupon_active" wire:model="is_active">
                    <label class="form-check-label" for="coupon_active">Active</label>
                </div>
                <div class="col-12">
                    <button class="btn btn-primary" wire:click="save">Save</button>
                    <button class="btn btn-outline-secondary" wire:click="$set('showForm', false)">Cancel</button>
                </div>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table">
                <thead>
                <tr>
                    <th>Code</th>
                    <th>Type</th>
                    <th>Value</th>
                    <th>Used</th>
                    <th>Active</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($coupons as $coupon)
                    <tr>
                        <td>{{ $coupon->code }}</td>
                        <td>{{ $coupon->type }}</td>
                        <td>{{ $coupon->value }}</td>
                        <td>{{ $coupon->used_count }}{{ $coupon->max_uses ? ' / '.$coupon->max_uses : '' }}</td>
                        <td>{{ $coupon->is_active ? 'Yes' : 'No' }}</td>
                        <td class="d-flex gap-1">
                            <button class="btn btn-sm btn-outline-primary" wire:click="edit({{ $coupon->id }})">Edit</button>
                            <button class="btn btn-sm btn-outline-danger" wire:click="delete({{ $coupon->id }})" wire:confirm="Delete coupon?">Delete</button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body">{{ $coupons->links() }}</div>
    </div>
</div>
