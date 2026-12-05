<?php

namespace App\Livewire\Notifications;

use App\Models\Notification;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class All extends Component
{
    use WithPagination;

    public string $title = '';

    public string $description = '';

    public ?int $user_id = null;

    public bool $sendToAll = false;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        return view('livewire.notifications.all', [
            'notifications' => Notification::query()
                ->with('user')
                ->latest()
                ->paginate(12),
            'users' => User::query()->select('id', 'name', 'email')->orderBy('name')->get(),
        ]);
    }

    public function send(): void
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'user_id' => $this->sendToAll ? 'nullable' : 'required|exists:users,id',
        ]);

        $payload = [
            'title' => $this->title,
            'description' => $this->description,
            'is_read' => false,
        ];

        if ($this->sendToAll) {
            User::query()->select('id')->chunkById(100, function ($users) use ($payload) {
                foreach ($users as $user) {
                    Notification::query()->create([
                        ...$payload,
                        'user_id' => $user->id,
                    ]);
                }
            });
        } else {
            Notification::query()->create([
                ...$payload,
                'user_id' => $this->user_id,
            ]);
        }

        $this->reset(['title', 'description', 'user_id', 'sendToAll']);
    }

    public function delete(int $id): void
    {
        Notification::query()->whereKey($id)->delete();
    }
}
