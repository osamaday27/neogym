<?php

namespace App\Http\Livewire\gym;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Gym\Trainer;
use App\Models\Gym\Branch;
use App\Traits\web\file_storage;

class TrainerManagement extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = \App\Support\GymPermissions::TRAINERS;

    use WithPagination, WithFileUploads, file_storage;

    protected $paginationTheme = 'bootstrap';

    // 🧭 Tabs
    public $activeTab = 'list';
    public $search = '';
    public $statusFilter = '';
    public $viewTrainerId;

    // 📋 بيانات النموذج
    public $selected_id;
    public $photo, $code, $first_name, $last_name, $gender, $birthdate, $phone, $email,
           $specialization, $certifications = [], $experience_years, $bio,
           $salary, $commission_rate, $status = 'active', $branch_id;

    protected $rules = [
        'first_name' => 'required|string|max:100',
        'gender' => 'nullable|in:male,female',
        'salary' => 'nullable|numeric|min:0',
        'commission_rate' => 'nullable|numeric|min:0|max:100',
        'photo' => 'nullable',
    ];

    // 🧩 عرض البيانات
    public function render()
    {
        $trainers = Trainer::with('branch')
            ->when($this->search, fn($q) =>
                $q->where('first_name', 'like', "%{$this->search}%")
                  ->orWhere('last_name', 'like', "%{$this->search}%")
                  ->orWhere('phone', 'like', "%{$this->search}%"))
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->latest()
            ->paginate(10);

        $branches = Branch::orderBy('name')->get();
        $viewTrainer = $this->viewTrainerId ? Trainer::with('branch')->find($this->viewTrainerId) : null;

        return view('livewire.gym.trainer-management', compact('trainers', 'branches', 'viewTrainer'));
    }

    // 💾 حفظ المدرب
    public function save()
    {
        $this->validate();

        $existing = $this->selected_id ? Trainer::withTrashed()->find($this->selected_id) : null;

        // 📸 معالجة الصورة
        $path = null;
        if ($this->photo && is_object($this->photo)) {
            $path = $this->file_storage($this->photo, 'trainers');
        } elseif ($existing) {
            $path = $existing->photo;
        }

        Trainer::updateOrCreate(
            ['id' => $this->selected_id],
            [
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'gender' => $this->gender,
                'birthdate' => $this->birthdate,
                'phone' => $this->phone,
                'email' => $this->email,
                'specialization' => $this->specialization,
                'certifications' => $this->certifications ?: [],
                'experience_years' => $this->experience_years ?? 0,
                'bio' => $this->bio,
                'salary' => $this->salary ?? 0,
                'commission_rate' => $this->commission_rate ?? 0,
                'status' => $this->status,
                'branch_id' => $this->branch_id,
                'photo' => $path,
            ]
        );

        session()->flash('success', $this->selected_id ? __('تم تحديث بيانات المدرب بنجاح ✅') : __('تم إضافة المدرب بنجاح 🎯'));
        $this->resetInputs();
        $this->activeTab = 'list';
    }

    // ✏️ تعديل
    public function edit($id)
    {
        $trainer = Trainer::findOrFail($id);
        foreach ($trainer->toArray() as $key => $value) {
            if (property_exists($this, $key)) $this->$key = $value;
        }

        $this->birthdate = optional($trainer->birthdate)->format('Y-m-d');
        $this->selected_id = $id;
        $this->activeTab = 'form';
    }

    // 👁️ عرض التفاصيل
    public function viewDetails($id)
    {
        $this->viewTrainerId = $id;
        $this->activeTab = 'details';
    }

    // 🗑️ حذف
    public function delete($id)
    {
        Trainer::findOrFail($id)->delete();
        session()->flash('success', __('تم حذف المدرب بنجاح 🗑️'));
    }

    // 🔁 إعادة التهيئة
    public function resetInputs()
    {
        $this->reset([
            'selected_id', 'photo', 'code', 'first_name', 'last_name', 'gender', 'birthdate',
            'phone', 'email', 'specialization', 'certifications', 'experience_years', 'bio',
            'salary', 'commission_rate', 'status', 'branch_id'
        ]);
        $this->status = 'active';
    }

    // 🔄 التبديل بين التبويبات
    public function setTab($tab)
    {
        $this->activeTab = $tab;
        if ($tab === 'form') $this->resetInputs();
    }
}