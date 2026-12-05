<?php

namespace App\Livewire\Comments;

use App\Models\Comment;
use Livewire\Component;
use Livewire\WithPagination;

class All extends Component
{
    use WithPagination;

    public string $search = '';

    protected $paginationTheme = 'bootstrap';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $comments = Comment::query()
            ->with(['user', 'product'])
            ->when($this->search !== '', function ($query) {
                $query->where('comment', 'like', '%'.$this->search.'%')
                    ->orWhereHas('user', fn ($q) => $q->where('name', 'like', '%'.$this->search.'%'));
            })
            ->latest()
            ->paginate(12);

        return view('livewire.comments.all', [
            'comments' => $comments,
        ]);
    }

    public function approve(int $id): void
    {
        Comment::query()->whereKey($id)->update(['approved' => true]);
    }

    public function reject(int $id): void
    {
        Comment::query()->whereKey($id)->update(['approved' => false]);
    }

    public function delete(int $id): void
    {
        Comment::query()->whereKey($id)->delete();
    }
}
