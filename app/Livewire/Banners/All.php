<?php

namespace App\Livewire\Banners;

use App\Models\Banner;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class All extends Component
{
    use WithFileUploads;
    use WithPagination;

    public string $search = '';

    public bool $showForm = false;

    public ?int $editingId = null;

    #[Rule('required|string|max:255')]
    public string $alt = '';

    #[Rule('required|string|max:255')]
    public string $link = '';

    public $banner;

    public $expired_at = null;

    public bool $is_enable = true;

    protected $paginationTheme = 'bootstrap';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $banners = Banner::query()
            ->when($this->search !== '', fn ($q) => $q->where('alt', 'like', '%'.$this->search.'%'))
            ->latest()
            ->paginate(10);

        return view('livewire.banners.all', [
            'banners' => $banners,
        ]);
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $banner = Banner::query()->findOrFail($id);
        $this->editingId = $banner->id;
        $this->alt = $banner->alt;
        $this->link = $banner->link;
        $this->expired_at = optional($banner->expired_at)->format('Y-m-d\TH:i');
        $this->is_enable = (bool) $banner->is_enable;
        $this->banner = null;
        $this->showForm = true;
    }

    public function save(): void
    {
        $rules = [
            'alt' => 'required|string|max:255',
            'link' => 'required|string|max:255',
            'expired_at' => 'nullable|date',
            'is_enable' => 'boolean',
        ];

        if (! $this->editingId) {
            $rules['banner'] = 'required|image|max:2048';
        } elseif ($this->banner) {
            $rules['banner'] = 'image|max:2048';
        }

        $this->validate($rules);

        $data = [
            'alt' => $this->alt,
            'link' => $this->link,
            'expired_at' => $this->expired_at ?: null,
            'is_enable' => $this->is_enable,
        ];

        if ($this->banner) {
            $data['banner'] = storeUploadedFile($this->banner, 'banners');
        }

        if ($this->editingId) {
            Banner::query()->whereKey($this->editingId)->update($data);
        } else {
            Banner::query()->create($data);
        }

        $this->resetForm();
        $this->showForm = false;
    }

    public function delete(int $id): void
    {
        Banner::query()->whereKey($id)->delete();
    }

    public function toggle(int $id): void
    {
        $banner = Banner::query()->findOrFail($id);
        $banner->update(['is_enable' => ! $banner->is_enable]);
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->alt = '';
        $this->link = '';
        $this->banner = null;
        $this->expired_at = null;
        $this->is_enable = true;
        $this->resetValidation();
    }
}
