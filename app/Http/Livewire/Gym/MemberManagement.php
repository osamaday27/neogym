<?php

namespace App\Http\Livewire\Gym;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Gym\Member;
use App\Models\Gym\Branch;
use Illuminate\Support\Facades\Storage;
use App\Traits\web\file_storage;

class MemberManagement extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = \App\Support\GymPermissions::MEMBERS;

    use WithPagination, WithFileUploads, file_storage;

    protected $paginationTheme = 'bootstrap';

    public $activeTab = 'list',
        $search = '';
    public $statusFilter = ''; // فلتر الحالة
    public $viewMemberId; // لعرض التفاصيل

    public $photo;
    public $selected_id;
    public $first_name,
        $last_name,
        $gender,
        $birthdate,
        $national_id,
        $phone,
        $phone_alt,
        $email,
        $address,
        $city,
        $country,
        $emergency_contact_name,
        $emergency_contact_relation,
        $emergency_contact_phone,
        $join_date,
        $membership_type = 'monthly',
        $card_number,
        $status = 'active',
        $branch_id,
        $weight,
        $height,
        $blood_type,
        $medical_conditions,
        $allergies,
        $fitness_goals,
        $last_subscription_date,
        $registration_source,
        $referral_code,
        $notes;
// ✅ متغيرات التحكم في الفورمات
public $showSubscriptionForm = false;
public $showSessionForm = false;

// 📦 متغيرات الاشتراكات
public $sub_plan_id, $sub_trainer_id, $sub_start_date, $sub_end_date,
       $sub_price, $sub_discount = 0, $sub_paid_amount = 0, $sub_payment_method = 'cash';

// 💪 متغيرات الجلسات الخاصة
public $session_subscription_id, $session_trainer_id, $session_date,
       $session_start_time, $session_end_time, $session_price, $session_notes;

    protected $rules = [
        'first_name' => 'required|string|max:100',
        'gender' => 'nullable|in:male,female',
        'membership_type' => 'required',
 
    ];

    public function render()
    {
        $members = Member::with('branch')
            ->when(
                $this->search,
                fn($q) => $q
                    ->where('first_name', 'like', "%{$this->search}%")
                    ->orWhere('last_name', 'like', "%{$this->search}%")
                    ->orWhere('phone', 'like', "%{$this->search}%"),
            )
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->latest()
            ->paginate(10);

        $viewMember = null;
        $subscriptions = collect(); // ✅ تعريف فارغ لتفادي undefined
        $privateSessions = collect();

        if ($this->viewMemberId) {
            $viewMember = Member::with(['branch', 'subscriptions.plan', 'subscriptions.trainer', 'privateSessions.trainer'])->find($this->viewMemberId);

            if ($viewMember) {
                $subscriptions = $viewMember->subscriptions->sortByDesc('start_date')->values();
                $privateSessions = $viewMember->privateSessions->sortByDesc('session_date')->values();
            }
        }

        $branches = Branch::orderBy('name')->get();

        return view('livewire.gym.member-management', compact('members', 'viewMember', 'branches', 'subscriptions', 'privateSessions'));
    }

    public function save()
    {
        $this->validate();

        $photoPath = null;

        // حفظ الصورة الجديدة فقط
        if ($this->photo && is_object($this->photo)) {
            $photoPath = $this->file_storage($this->photo, 'members');
        } else {
            // الاحتفاظ بالصورة القديمة
            $photoPath = $this->selected_id ? Member::find($this->selected_id)?->photo : null;
        }

        Member::updateOrCreate(
            ['id' => $this->selected_id],
            [
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'gender' => $this->gender,
                'birthdate' => $this->birthdate,
                'national_id' => $this->national_id,
                'phone' => $this->phone,
                'phone_alt' => $this->phone_alt,
                'email' => $this->email,
                'address' => $this->address,
                'city' => $this->city,
                'country' => $this->country,
                'emergency_contact_name' => $this->emergency_contact_name,
                'emergency_contact_relation' => $this->emergency_contact_relation,
                'emergency_contact_phone' => $this->emergency_contact_phone,
                'join_date' => $this->join_date ?? now(),
                'membership_type' => $this->membership_type,
                'card_number' => $this->card_number,
                'status' => $this->status,
                'branch_id' => $this->branch_id,
                'weight' => $this->weight,
                'height' => $this->height,
                'blood_type' => $this->blood_type,
                'medical_conditions' => $this->medical_conditions,
                'allergies' => $this->allergies,
                'fitness_goals' => $this->fitness_goals,
                'last_subscription_date' => $this->last_subscription_date,
                'registration_source' => $this->registration_source,
                'referral_code' => $this->referral_code,
                'notes' => $this->notes,
                'photo' => $photoPath,
            ],
        );

        session()->flash('success', $this->selected_id ? __('gym_trans.updated') : __('gym_trans.added'));
        $this->resetInputs();
        $this->activeTab = 'list';
    }

    public function edit($id)
    {
        $member = Member::findOrFail($id);

        $this->selected_id = $member->id;
        $this->first_name = $member->first_name;
        $this->last_name = $member->last_name;
        $this->gender = $member->gender;
        $this->birthdate = $member->birthdate ? $member->birthdate->format('Y-m-d') : null;
        $this->national_id = $member->national_id;
        $this->phone = $member->phone;
        $this->phone_alt = $member->phone_alt;
        $this->email = $member->email;
        $this->address = $member->address;
        $this->city = $member->city;
        $this->country = $member->country;
        $this->emergency_contact_name = $member->emergency_contact_name;
        $this->emergency_contact_relation = $member->emergency_contact_relation;
        $this->emergency_contact_phone = $member->emergency_contact_phone;
        $this->join_date = $member->join_date ? $member->join_date->format('Y-m-d') : null;
        $this->membership_type = $member->membership_type;
        $this->card_number = $member->card_number;
        $this->status = $member->status;
        $this->branch_id = $member->branch_id;
        $this->weight = $member->weight;
        $this->height = $member->height;
        $this->blood_type = $member->blood_type;
        $this->medical_conditions = $member->medical_conditions;
        $this->allergies = $member->allergies;
        $this->fitness_goals = $member->fitness_goals;
        $this->last_subscription_date = $member->last_subscription_date ? $member->last_subscription_date->format('Y-m-d') : null;
        $this->registration_source = $member->registration_source;
        $this->referral_code = $member->referral_code;
        $this->notes = $member->notes;
        $this->photo = $member->photo;

        $this->activeTab = 'form';
    }

    public function viewDetails($id)
    {
        $this->viewMemberId = $id;
        $this->activeTab = 'details';
    }

    public function delete($id)
    {
        Member::findOrFail($id)->delete();
        session()->flash('success', __('gym_trans.deleted'));
    }

    public function resetInputs()
    {
        $this->reset(['selected_id', 'photo', 'first_name', 'last_name', 'gender', 'birthdate', 'national_id', 'phone', 'phone_alt', 'email', 'address', 'city', 'country', 'emergency_contact_name', 'emergency_contact_relation', 'emergency_contact_phone', 'join_date', 'card_number', 'weight', 'height', 'blood_type', 'medical_conditions', 'allergies', 'fitness_goals', 'notes']);
        $this->status = 'active';
        $this->membership_type = 'monthly';
    }

    public function setTab($tab)
    {
        $this->activeTab = $tab;
        if ($tab === 'form') {
            $this->resetInputs();
        }
    }

    // ===== دوال الاشتراكات =====

    public function openSubscriptionForm()
    {
        $this->showSubscriptionForm = true;
        $this->sub_start_date = now()->format('Y-m-d');
    }

    public function closeSubscriptionForm()
    {
        $this->showSubscriptionForm = false;
        $this->reset(['sub_plan_id', 'sub_trainer_id', 'sub_start_date', 'sub_end_date', 'sub_price', 'sub_discount', 'sub_paid_amount', 'sub_payment_method']);
    }

    public function saveSubscription()
    {
        $this->validate([
            'sub_plan_id' => 'required|exists:subscription_plans,id',
            'sub_start_date' => 'required|date',
            'sub_end_date' => 'required|date|after:sub_start_date',
            'sub_price' => 'required|numeric|min:0',
            'sub_paid_amount' => 'required|numeric|min:0',
        ]);

        try {
            $total = $this->sub_price - $this->sub_discount;
            $remaining = $total - $this->sub_paid_amount;

            \App\Models\Gym\MemberSubscription::create([
                'member_id' => $this->viewMemberId,
                'plan_id' => $this->sub_plan_id,
                'trainer_id' => $this->sub_trainer_id,
                'start_date' => $this->sub_start_date,
                'end_date' => $this->sub_end_date,
                'price' => $this->sub_price,
                'discount' => $this->sub_discount,
                'total' => $total,
                'paid_amount' => $this->sub_paid_amount,
                'remaining_amount' => $remaining,
                'payment_method' => $this->sub_payment_method,
                'payment_status' => $remaining == 0 ? 'paid' : ($this->sub_paid_amount > 0 ? 'partial' : 'unpaid'),
                'status' => 'active',
            ]);

            session()->flash('success', __('✅ تم إضافة الاشتراك بنجاح'));
            $this->closeSubscriptionForm();

            // إعادة تحميل البيانات
            $this->dispatch('refresh')->self();
        } catch (\Throwable $th) {
            session()->flash('error', __('حدث خطأ: ') . $th->getMessage());
            \Log::error('Subscription Error: ' . $th->getMessage());
        }
    }

    // ===== دوال الحصص الخاصة =====

    public function openSessionForm()
    {
        $this->showSessionForm = true;
        $this->session_date = now()->format('Y-m-d');
    }

    public function closeSessionForm()
    {
        $this->showSessionForm = false;
        $this->reset(['session_subscription_id', 'session_trainer_id', 'session_date', 'session_start_time', 'session_end_time', 'session_price', 'session_notes']);
    }

    public function saveSession()
    {
        $this->validate([
            'session_trainer_id' => 'required|exists:gym_trainers,id',
            'session_date' => 'required|date',
            'session_start_time' => 'required',
            'session_end_time' => 'required',
            'session_price' => 'required|numeric|min:0',
        ]);

        try {
            \App\Models\Gym\PrivateSession::create([
                'member_id' => $this->viewMemberId,
                'trainer_id' => $this->session_trainer_id,
                'subscription_id' => $this->session_subscription_id,
                'session_date' => $this->session_date,
                'start_time' => $this->session_start_time,
                'end_time' => $this->session_end_time,
                'price' => $this->session_price,
                'status' => 'scheduled',
                'payment_status' => 'unpaid',
                'notes' => $this->session_notes,
            ]);

            session()->flash('success', __('✅ تم إضافة الحصة الخاصة بنجاح'));
            $this->closeSessionForm();

            // إعادة تحميل البيانات
            $this->dispatch('refresh')->self();
        } catch (\Throwable $th) {
            session()->flash('error', __('حدث خطأ: ') . $th->getMessage());
            \Log::error('Session Error: ' . $th->getMessage());
        }
    }
}