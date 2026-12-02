<?php

namespace App\Http\Livewire\Gym;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Gym\PrivatePlan;
use App\Models\Gym\Trainer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\Gym\PrivatePlanSale;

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

    /** Trainer of the plan being edited (an inactive trainer stays valid for its existing plans). */
    public $original_trainer_id;

    protected function rules()
    {
        return [
            'name' => [
                'required', 'string', 'min:3', 'max:150',
                Rule::unique('gym_private_plans', 'name')
                    ->ignore($this->selected_id)
                    ->where(fn ($q) => $q->where('trainer_id', $this->trainer_id)->whereNull('deleted_at')),
            ],
            'trainer_id' => [
                'required', 'integer',
                Rule::exists('gym_trainers', 'id')->where(function ($q) {
                    $q->whereNull('deleted_at')->where(function ($q) {
                        $q->where('status', 'active');
                        if ($this->original_trainer_id) {
                            $q->orWhere('id', $this->original_trainer_id);
                        }
                    });
                }),
            ],
            'duration_days' => 'required|integer|min:1|max:365',
            'total_sessions' => 'required|integer|min:1|max:200|lte:duration_days',
            'session_duration' => 'required|integer|min:15|max:240',
            'price_per_session' => 'required|numeric|min:1|max:100000',
            'notify_before_end' => 'required|integer|min:0|max:30|lt:duration_days',
            'status' => 'required|in:active,inactive',
            'description' => 'nullable|string|max:500',
        ];
    }

    protected function messages(): array
    {
        return [
            'name.unique' => __('يوجد خطة بنفس الاسم لهذا المدرب'),
            'trainer_id.exists' => __('المدرب المحدد غير موجود أو غير نشط'),
            'total_sessions.lte' => __('عدد الجلسات لا يمكن أن يزيد عن مدة الخطة بالأيام'),
            'notify_before_end.lt' => __('مدة التنبيه يجب أن تكون أقل من مدة الخطة'),
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'name' => __('اسم الخطة'),
            'trainer_id' => __('المدرب'),
            'duration_days' => __('المدة (بالأيام)'),
            'total_sessions' => __('عدد الجلسات'),
            'session_duration' => __('مدة الجلسة (دقيقة)'),
            'price_per_session' => __('سعر الجلسة'),
            'notify_before_end' => __('مدة التنبيه قبل الانتهاء (يوم)'),
            'status' => __('الحالة'),
            'description' => __('الوصف'),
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

    /** Validate each field as it changes; recompute the total on the server. */
    public function updated($field)
    {
        if (in_array($field, ['price_per_session', 'total_sessions'], true)) {
            $this->total_price = $this->computedTotal();
        }

        if (array_key_exists($field, $this->rules())) {
            $this->validateOnly($field);
        }

        // cross-field rules depend on duration_days
        if ($field === 'duration_days') {
            foreach (['total_sessions', 'notify_before_end'] as $dependent) {
                if ($this->$dependent !== null && $this->$dependent !== '') {
                    $this->validateOnly($dependent);
                }
            }
        }
    }

    private function computedTotal(): float
    {
        return round((float) $this->price_per_session * (int) $this->total_sessions, 2);
    }

    public function save()
    {
        $this->name = trim((string) $this->name);
        $this->description = trim((string) $this->description) ?: null;

        $data = $this->validate();

        PrivatePlan::updateOrCreate(
            ['id' => $this->selected_id],
            $data + [
                'total_price' => $this->computedTotal(), // never trust the client-side total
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
        $this->resetValidation();
        $this->fill($plan->only(['name', 'trainer_id', 'duration_days', 'total_sessions', 'session_duration', 'price_per_session', 'total_price', 'notify_before_end', 'status', 'description']));
        $this->original_trainer_id = $plan->trainer_id;
        $this->selected_id = $id;
        $this->activeTab = 'form';
    }

    // 🗑️ حذف
    public function delete($id)
    {
        $plan = PrivatePlan::findOrFail($id);

        if (PrivatePlanSale::where('plan_id', $plan->id)->where('status', 'active')->exists()) {
            session()->flash('error', __('لا يمكن حذف خطة لها اشتراكات نشطة — قم بإيقافها بدلاً من ذلك'));

            return;
        }

        $plan->delete();
        session()->flash('success', __('تم حذف الخطة بنجاح 🗑️'));
    }

    // 🔄 إعادة ضبط
    public function resetInputs()
    {
        $this->reset([
            'selected_id', 'name', 'trainer_id', 'duration_days', 'total_sessions',
            'session_duration', 'price_per_session', 'total_price', 'notify_before_end',
            'status', 'description', 'original_trainer_id',
        ]);
        $this->resetValidation();
        $this->fill(['status' => 'active', 'duration_days' => 30, 'session_duration' => 60, 'notify_before_end' => 3]);
    }

    // 🔘 التحكم في التابات
    public function setTab($tab)
    {
        $this->activeTab = $tab;
        if ($tab === 'form') $this->resetInputs();
    }
}