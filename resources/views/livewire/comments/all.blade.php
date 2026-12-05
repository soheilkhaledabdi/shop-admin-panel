<div>
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Comments /</span> Moderation</h4>

    <div class="card mb-4">
        <div class="card-body">
            <input type="text" class="form-control" placeholder="Search comments" wire:model.live.debounce.300ms="search">
        </div>
    </div>

    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
                <tr>
                    <th>User</th>
                    <th>Product</th>
                    <th>Comment</th>
                    <th>Rate</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($comments as $comment)
                    <tr>
                        <td>{{ $comment->user?->name }}</td>
                        <td>{{ $comment->product?->title }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($comment->comment, 60) }}</td>
                        <td>{{ $comment->rate }}</td>
                        <td>
                            @if($comment->approved)
                                <span class="badge bg-label-success">Approved</span>
                            @else
                                <span class="badge bg-label-warning">Pending</span>
                            @endif
                        </td>
                        <td class="d-flex gap-1">
                            <button class="btn btn-sm btn-success" wire:click="approve({{ $comment->id }})">Approve</button>
                            <button class="btn btn-sm btn-warning" wire:click="reject({{ $comment->id }})">Reject</button>
                            <button class="btn btn-sm btn-danger" wire:click="delete({{ $comment->id }})" wire:confirm="Delete this comment?">Delete</button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-body">
            {{ $comments->links() }}
        </div>
    </div>
</div>
