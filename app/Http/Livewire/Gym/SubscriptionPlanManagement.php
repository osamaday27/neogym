<?php

namespace App\Http\Livewire\Gym;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Gym\SubscriptionPlan;
use Illuminate\Validation\Rule;

class SubscriptionPlanManagement extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = \App\Support\GymPermissions::SUBSCRIPTIONS;

    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $activeTab = 'list';
    public $search = '';
    public $statusFilter = '';

    public $selected_id;
    public $name;
    public $duration_days;
    public $sessions_per_week;
    public $total_sessions;
    public $guest_sessions;
    public $guest_days = [];
    public $price;
    public $notify_before_end;
    public $status = 'active';
    public $description;

    // ✅ ضع القواعد هنا كدالة بدلًا من property
    protected function rules()
    {
        return [
            'name' => 'required|string|max:150',
            'duration_days' => 'required|integer|min:1',
            'sessions_per_week' => 'nullable|integer|min:0',
            'total_sessions' => 'nullable|integer|min:0',
            'guest_sessions' => 'nullable|integer|min:0',
            'guest_days' => 'nullable|array',
            'price' => 'required|numeric|min:0',
            'notify_before_end' => 'required|integer|min:0|max:30',
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'description' => 'nullable|string|max:500',
        ];
    }

    public function render()
    {
        $plans = SubscriptionPlan::when($this->search, fn($q) =>
                $q->where('name', 'like', "%{$this->search}%"))
            ->when($this->statusFilter, fn($q) =>
                $q->where('status', $this->statusFilter))
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.gym.subscription-plan-management', compact('plans'));
    }

    public function save()
    {
        $this->validate();

        SubscriptionPlan::updateOrCreate(
            ['id' => $this->selected_id],
            [
                'name' => $this->name,
                'duration_days' => $this->duration_days,
                'sessions_per_week' => $this->sessions_per_week,
                'total_sessions' => $this->total_sessions,
                'guest_sessions' => $this->guest_sessions,
                'guest_days' => $this->guest_days,
                'price' => $this->price,
                'notify_before_end' => $this->notify_before_end,
                'status' => $this->status,
                'description' => $this->description,
            ]
        );

        session()->flash('success', $this->selected_id ? __('✅ تم تحديث الخطة بنجاح') : __('✅ تم إضافة الخطة بنجاح'));
        $this->resetInputs();
        $this->activeTab = 'list';
    }

    public function edit($id)
    {
        $plan = SubscriptionPlan::findOrFail($id);
        foreach ($plan->toArray() as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }

        $this->selected_id = $id;
        $this->activeTab = 'form';
    }

    public function delete($id)
    {
        SubscriptionPlan::findOrFail($id)->delete();
        session()->flash('success', __('🗑️ تم حذف الخطة بنجاح'));
    }

    public function setTab($tab)
    {
        $this->activeTab = $tab;
        if ($tab === 'form') {
            $this->resetInputs();
        }
    }

    public function resetInputs()
    {
        $this->reset([
            'selected_id',
            'name',
            'duration_days',
            'sessions_per_week',
            'total_sessions',
            'guest_sessions',
            'guest_days',
            'price',
            'notify_before_end',
            'description',
        ]);
        $this->guest_days = [];
        $this->status = 'active';
    }
}