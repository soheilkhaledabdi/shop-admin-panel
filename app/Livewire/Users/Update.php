<?php

namespace App\Livewire\Users;

use App\Models\User;
use Livewire\Attributes\On;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\Permission\Models\Role;

class Update extends Component
{
    use WithFileUploads;

    public $id;

    #[Rule('required')]
    public $name;

    public $email;

    public $mobile;

    public string $role = '';

    #[Rule('nullable|mimes:jpeg,png,jpg,gif|max:2048')]
    public $image;

    #[On('edit-user')]
    public function edit($id): void
    {
        $user = User::query()->findOrFail($id);

        $this->id = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->mobile = $user->mobile;
        $this->role = $user->roles->pluck('name')->first() ?? '';
        $this->image = null;
    }

    public function update(): void
    {
        $user = User::query()->findOrFail($this->id);

        $data = [
            'name' => $this->name,
            'mobile' => $this->mobile ?? '',
        ];

        if ($this->image) {
            $data['profile_photo_path'] = storeUploadedFile($this->image, 'upload');
        }

        $user->update($data);

        if ($this->role !== '') {
            $user->syncRoles([$this->role]);
            $user->update([
                'is_superuser' => $this->role === 'admin',
                'is_staff' => in_array($this->role, ['admin', 'staff', 'support'], true),
            ]);
        }

        $this->dispatch('refresh-users');
        $this->dispatch('reset-modal');
    }

    public function render()
    {
        return view('livewire.users.update', [
            'roles' => Role::query()->pluck('name'),
        ]);
    }
}
