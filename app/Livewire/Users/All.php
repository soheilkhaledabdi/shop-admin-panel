<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Attributes\On;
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
        $users = User::query()
            ->select('id', 'name', 'mobile', 'email', 'is_superuser', 'is_staff')
            ->when($this->search !== '', function ($query) {
                $query->where(function ($inner) {
                    $inner->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('email', 'like', '%'.$this->search.'%')
                        ->orWhere('mobile', 'like', '%'.$this->search.'%');
                });
            })
            ->latest()
            ->paginate(12);

        return view('livewire.users.all', [
            'users' => $users,
        ]);
    }

    #[On('goOn-Delete')]
    public function delete($id): void
    {
        $user = User::query()->find($id);

        if ($user) {
            $user->delete();
            $this->dispatch('deleted');
        }
    }

    #[On('refresh-users')]
    public function refreshUsers(): void
    {
        $this->resetPage();
    }
}
