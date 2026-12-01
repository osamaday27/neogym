<?php

namespace App\Http\Livewire\Gym;

use Livewire\Component;
use App\Models\Gym\Coupon;
use App\Models\Gym\MembershipPlan;
use Illuminate\Support\Str;

class Coupons extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = \App\Support\GymPermissions::SUBSCRIPTIONS;

    public $coupons;
    public $code, $name, $discount_type = 'percentage', $discount_value = 0;
    public $min_amount, $usage_limit, $usage_per_user = 1;
    public $start_date, $end_date, $status = 'active';
    public $allow_with_offer = false;
    public $plan_id;
    public $coupon_id;
    public $isEdit = false;

    protected function rules()
    {
        return [
            'code' => 'required|string|max:50|unique:gym_coupons,code' . ($this->isEdit ? ',' . $this->coupon_id : ''),
            'discount_value' => 'required|numeric|min:0',
            'discount_type' => 'required|in:percentage,fixed',
            'status' => 'required|in:active,inactive,expired',
        ];
    }

    public function mount()
    {
        $this->loadCoupons();
    }

    public function loadCoupons()
    {
        $this->coupons = Coupon::with('plan')->orderBy('id', 'desc')->get();
    }

    public function generateCode()
    {
        $this->code = strtoupper(Str::random(8));
    }

    public function save()
    {
        $data = $this->validate();

        $data['name'] = $this->name;
        $data['min_amount'] = $this->min_amount;
        $data['usage_limit'] = $this->usage_limit;
        $data['usage_per_user'] = $this->usage_per_user;
        $data['start_date'] = $this->start_date;
        $data['end_date'] = $this->end_date;
        $data['allow_with_offer'] = $this->allow_with_offer ? 1 : 0;
        $data['plan_id'] = $this->plan_id;
        $data['created_by'] = auth()->id();

        if ($this->isEdit && $this->coupon_id) {
            $coupon = Coupon::findOrFail($this->coupon_id);
            $coupon->update($data);
            session()->flash('success', __('✅ تم تحديث الكوبون بنجاح'));
        } else {
            Coupon::create($data);
            session()->flash('success', __('✅ تم إنشاء الكوبون بنجاح'));
        }

        $this->resetInput();
        $this->loadCoupons();
    }

    public function edit($id)
    {
        $coupon = Coupon::findOrFail($id);
        $this->coupon_id = $coupon->id;
        $this->code = $coupon->code;
        $this->name = $coupon->name;
        $this->discount_type = $coupon->discount_type;
        $this->discount_value = $coupon->discount_value;
        $this->min_amount = $coupon->min_amount;
        $this->usage_limit = $coupon->usage_limit;
        $this->usage_per_user = $coupon->usage_per_user;
        $this->start_date = $coupon->start_date;
        $this->end_date = $coupon->end_date;
        $this->status = $coupon->status;
        $this->allow_with_offer = $coupon->allow_with_offer;
        $this->plan_id = $coupon->plan_id;
        $this->isEdit = true;
    }

    public function delete($id)
    {
        Coupon::findOrFail($id)->delete();
        session()->flash('success', __('🗑️ تم حذف الكوبون بنجاح'));
        $this->loadCoupons();
    }

    public function resetInput()
    {
        $this->reset([
            'coupon_id', 'code', 'name', 'discount_type', 'discount_value',
            'min_amount', 'usage_limit', 'usage_per_user', 'start_date',
            'end_date', 'status', 'allow_with_offer', 'plan_id', 'isEdit'
        ]);
    }

    public function render()
    {
        return view('livewire.gym.coupons', [
            'plans' => MembershipPlan::where('status', 'active')->get(),
        ])->layout('layouts.masterliveware');
    }
}