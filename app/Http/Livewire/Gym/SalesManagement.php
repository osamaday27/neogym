<?php

namespace App\Http\Livewire\Gym;

use Livewire\Component;
use App\Models\Gym\{MemberSubscription, PrivatePlan};
use App\User;
use Illuminate\Support\Facades\DB;

class SalesManagement extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = \App\Support\GymPermissions::FINANCE;

    public $innerTab = 'subscriptions';
    public $salesRecords = [];
    public $salesFilter = [
        'from_date' => null,
        'to_date' => null,
        'sales_person' => null,
    ];

    protected $listeners = [
        'subscriptionCreated' => 'loadSalesData', // لتحديث الجدول بعد إنشاء اشتراك جديد
    ];

    public function mount()
    {
        $this->loadSalesData();
    }

    public function setInnerTab($tab)
    {
        $this->innerTab = $tab;
        if ($tab !== 'create_subscription') {
            $this->loadSalesData();
        }
    }

    public function updatedSalesFilter()
    {
        $this->loadSalesData();
    }

    public function loadSalesData()
    {
        switch ($this->innerTab) {
            // ✅ تم التصحيح هنا
            case 'subscriptions':
                $this->salesRecords = DB::table('member_subscriptions')
                    ->leftJoin('users', 'users.id', '=', 'member_subscriptions.user_id')
                    ->select(
                        'member_subscriptions.id',
                        'member_subscriptions.member_id',
                        'member_subscriptions.plan_id',
                        'member_subscriptions.total',
                        'member_subscriptions.status',
                        'member_subscriptions.created_at',
                        'users.name as sales_person'
                    )
                    ->when($this->salesFilter['sales_person'], function ($q) {
                        $q->where('users.id', $this->salesFilter['sales_person']);
                    })
                    ->when($this->salesFilter['from_date'], function ($q) {
                        $q->whereDate('member_subscriptions.created_at', '>=', $this->salesFilter['from_date']);
                    })
                    ->when($this->salesFilter['to_date'], function ($q) {
                        $q->whereDate('member_subscriptions.created_at', '<=', $this->salesFilter['to_date']);
                    })
                    ->orderBy('member_subscriptions.created_at', 'desc')
                    ->limit(500)
                    ->get();
                break;

            case 'privateplan':
                $this->salesRecords = PrivatePlan::with('trainer', 'creator')->latest()->limit(500)->get();
                break;

            case 'classes':
                $this->salesRecords = DB::table('gym_classes')
                    ->leftJoin('gym_trainers', 'gym_trainers.id', '=', 'gym_classes.trainer_id')
                    ->select('gym_classes.*', 'gym_trainers.first_name', 'gym_trainers.last_name')
                    ->orderBy('gym_classes.weekday')
                    ->get();
                break;

            case 'payments':
                $this->salesRecords = DB::table('payments')
                    ->leftJoin('users', 'users.id', '=', 'payments.user_id')
                    ->select('payments.*', 'users.name as sales_person')
                    ->latest('payments.created_at')
                    ->limit(500)
                    ->get();
                break;
        }
    }

    public function render()
    {
        $salesPeople = User::select('id', 'name')->get();
        return view('livewire.gym.sales-management', [
            'salesPeople' => $salesPeople,
        ]);
    }
}