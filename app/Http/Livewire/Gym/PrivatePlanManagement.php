<?php

namespace App\Http\Livewire\Gym;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Gym\PrivatePlan;
use App\Models\Gym\Trainer;
use Illuminate\Support\Facades\Auth;

class PrivatePlanManagement extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = \App\Support\GymPermissions::TRAINERS;

    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    // 🧩 المتغيرات العامة
    public $activeTab = 'list', $search = '';
    public $statusFilter = '';

    // 📋 المتغيرات الخاصة بالنموذج
    public $selected_id;
    public $name, $trainer_id, $duration_days, $total_sessions, $session_duration,
           $price_per_session, $total_price, $notify_before_end, $status = 'active',
           $description;

    // ⚙️ القواعد
    protected function rules()
    {
        return [
            'name' => 'required|string|max:150',
            'trainer_id' => 'required|exists:gym_trainers,id',
            'duration_days' => 'required|integer|min:1',
            'total_sessions' => 'required|integer|min:1',
            'session_duration' => 'required|integer|min:15',
            'price_per_session' => 'required|numeric|min:0',
            'total_price' => 'required|numeric|min:0',
            'notify_before_end' => 'required|integer|min:0|max:30',
            'status' => 'required|in:active,inactive',
            'description' => 'nullable|string|max:500',
        ];
    }

    // 📊 عرض البيانات
   public function render()
{
    $plans = PrivatePlan::with('trainer')
        ->when($this->search, function ($q) {
            $q->where('name', 'like', "%{$this->search}%")
              ->orWhereHas('trainer', function ($t) {
                  $t->where('first_name', 'like', "%{$this->search}%")
                    ->orWhere('last_name', 'like', "%{$this->search}%");
              });
        })
        ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
        ->orderBy('id', 'desc') // ✅ استبدال orderBy('name') إلى id أو أي عمود حقيقي
        ->paginate(10);

    $trainers = \App\Models\Gym\Trainer::select('id', 'first_name', 'last_name')->get();

    return view('livewire.gym.private-plan-management', compact('plans', 'trainers'));
}

    // 🧮 حساب السعر الكلي تلقائيًا
    public function updated($field)
    {
        if (in_array($field, ['price_per_session', 'total_sessions'])) {
            $this->total_price = ($this->price_per_session ?? 0) * ($this->total_sessions ?? 0);
        }
    }

    // 💾 حفظ الخطة
    public function save()
    {
        $this->validate();

        PrivatePlan::updateOrCreate(
            ['id' => $this->selected_id],
            [
                'name' => $this->name,
                'trainer_id' => $this->trainer_id,
                'duration_days' => $this->duration_days,
                'total_sessions' => $this->total_sessions,
                'session_duration' => $this->session_duration,
                'price_per_session' => $this->price_per_session,
                'total_price' => $this->total_price,
                'notify_before_end' => $this->notify_before_end,
                'status' => $this->status,
                'description' => $this->description,
                'created_by' => Auth::id(),
            ]
        );

        session()->flash('success', $this->selected_id ? __('تم تعديل الخطة بنجاح ✅') : __('تم إنشاء الخطة بنجاح 🎉'));
        $this->resetInputs();
        $this->activeTab = 'list';
    }

    // ✏️ تعديل خطة
    public function edit($id)
    {
        $plan = PrivatePlan::findOrFail($id);
        foreach ($plan->toArray() as $k => $v) {
            if (property_exists($this, $k)) $this->$k = $v;
        }
        $this->selected_id = $id;
        $this->activeTab = 'form';
    }

    // 🗑️ حذف
    public function delete($id)
    {
        PrivatePlan::findOrFail($id)->delete();
        session()->flash('success', __('تم حذف الخطة بنجاح 🗑️'));
    }

    // 🔄 إعادة ضبط
    public function resetInputs()
    {
        $this->reset([
            'selected_id', 'name', 'trainer_id', 'duration_days', 'total_sessions',
            'session_duration', 'price_per_session', 'total_price', 'notify_before_end',
            'status', 'description'
        ]);
        $this->status = 'active';
    }

    // 🔘 التحكم في التابات
    public function setTab($tab)
    {
        $this->activeTab = $tab;
        if ($tab === 'form') $this->resetInputs();
    }
}