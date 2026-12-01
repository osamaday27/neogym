<?php

namespace App\Http\Livewire\Gym;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Gym\Offer;
use Illuminate\Support\Facades\Auth;

class OffersManagement extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = \App\Support\GymPermissions::SUBSCRIPTIONS;

    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $name, $type = 'fixed', $value, $start_date, $end_date, $status = 'active', $description;
    public $selected_id;

    public function render()
    {
        $offers = Offer::orderBy('id', 'desc')->paginate(10);
        return view('livewire.gym.offers-management', compact('offers'));
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:150',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:active,inactive,expired',
        ]);

        Offer::updateOrCreate(['id' => $this->selected_id], [
            'name' => $this->name,
            'type' => $this->type,
            'value' => $this->value,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'status' => $this->status,
            'description' => $this->description,
        ]);

        session()->flash('success', $this->selected_id ? __('تم تعديل العرض بنجاح ✅') : __('تم إنشاء العرض 🎉'));
        $this->resetInputs();
    }

    public function edit($id)
    {
        $offer = Offer::findOrFail($id);
        foreach ($offer->toArray() as $k => $v) if (property_exists($this, $k)) $this->$k = $v;
        $this->selected_id = $id;
    }

    public function delete($id)
    {
        Offer::findOrFail($id)->delete();
        session()->flash('success', __('تم حذف العرض 🗑️'));
    }

    public function resetInputs()
    {
        $this->reset(['selected_id', 'name', 'type', 'value', 'start_date', 'end_date', 'status', 'description']);
        $this->status = 'active';
        $this->type = 'fixed';
    }
}