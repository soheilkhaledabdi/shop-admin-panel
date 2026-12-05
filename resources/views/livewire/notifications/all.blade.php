<div>
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Notifications /</span> Manage</h4>

    <div class="card mb-4">
        <div class="card-header"><h5 class="mb-0">Send notification</h5></div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" class="form-control" wire:model="title">
                @error('title') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control" rows="3" wire:model="description"></textarea>
                @error('description') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="sendToAll" wire:model.live="sendToAll">
                <label class="form-check-label" for="sendToAll">Send to all users</label>
            </div>
            @unless($sendToAll)
                <div class="mb-3">
                    <label class="form-label">User</label>
                    <select class="form-select" wire:model="user_id">
                        <option value="">Select user</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                    @error('user_id') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>
            @endunless
            <button class="btn btn-primary" wire:click="send">Send</button>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
                <tr>
                    <th>User</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Read</th>
                    <th>Created</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @foreach($notifications as $notification)
                    <tr>
                        <td>{{ $notification->user?->name }}</td>
                        <td>{{ $notification->title }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($notification->description, 50) }}</td>
                        <td>{{ $notification->is_read ? 'Yes' : 'No' }}</td>
                        <td>{{ $notification->created_at?->format('Y-m-d H:i') }}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-danger" wire:click="delete({{ $notification->id }})" wire:confirm="Delete notification?">Delete</button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body">
            {{ $notifications->links() }}
        </div>
    </div>
</div>
