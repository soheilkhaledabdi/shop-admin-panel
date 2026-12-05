<?php

namespace App\Livewire\Coupons;

use App\Models\Coupon;
use Livewire\Component;
use Livewire\WithPagination;

class All extends Component
{
    use WithPagination;

    public bool $showForm = false;

    public ?int $editingId = null;

    public string $code = '';

    public string $type = 'percent';

    public int $value = 10;

    public int $min_order_amount = 0;

    public ?int $max_uses = null;

    public bool $is_active = true;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        return view('livewire.coupons.all', [
            'coupons' => Coupon::query()->latest()->paginate(10),
        ]);
    }

    public function create(): void
    {
        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $coupon = Coupon::query()->findOrFail($id);
        $this->editingId = $coupon->id;
        $this->code = $coupon->code;
        $this->type = $coupon->type;
        $this->value = $coupon->value;
        $this->min_order_amount = $coupon->min_order_amount;
        $this->max_uses = $coupon->max_uses;
        $this->is_active = $coupon->is_active;
        $this->showForm = true;
    }

    public function save(): void
    {
        $this->validate([
            'code' => 'required|string|max:50',
            'type' => 'required|in:percent,fixed',
            'value' => 'required|integer|min:1',
            'min_order_amount' => 'nullable|integer|min:0',
            'max_uses' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $data = [
            'code' => strtoupper($this->code),
            'type' => $this->type,
            'value' => $this->value,
            'min_order_amount' => $this->min_order_amount,
            'max_uses' => $this->max_uses,
            'is_active' => $this->is_active,
        ];

        if ($this->editingId) {
            Coupon::query()->whereKey($this->editingId)->update($data);
        } else {
            Coupon::query()->create($data);
        }

        $this->resetForm();
        $this->showForm = false;
    }

    public function delete(int $id): void
    {
        Coupon::query()->whereKey($id)->delete();
    }

    private function resetForm(): void
    {
        $this->editingId = null;
        $this->code = '';
        $this->type = 'percent';
        $this->value = 10;
        $this->min_order_amount = 0;
        $this->max_uses = null;
        $this->is_active = true;
    }
}
