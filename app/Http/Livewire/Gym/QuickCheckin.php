<?php

namespace App\Http\Livewire\Gym;

use Livewire\Component;
use App\Models\Gym\Member;
use App\Models\Gym\MemberSubscription;
use App\Models\Gym\Attendance;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use App\Services\Gym\AttendanceService;
use App\Services\Gym\CheckInResult;

class QuickCheckIn extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = \App\Support\GymPermissions::ATTENDANCE;

    public $member_code = '';
    public $member = null;
    public $stats = [];
    public $lastMessage = null;
    public $lastMessageTime = null;
    
    // ✅ معرف للكومبوننت (عشان نعرف الـ Global من العادي)
    public $isGlobal = false;

    protected $rules = [
        'member_code' => 'required|string|min:5'
    ];

    protected function messages(): array
    {
        return [
            'member_code.required' => __('يرجى إدخال كود العضو'),
            'member_code.min' => __('كود العضو يجب أن يكون 5 أحرف على الأقل'),
        ];
    }

    protected $listeners = [
        'refreshStats',
        'attendanceRecorded' => 'refreshStats',
        'memberDataLoaded' => 'handleMemberDataLoaded', // ✅ استقبال بيانات العضو من Global component
    ];

    public function mount($isGlobal = false)
    {
        $this->isGlobal = $isGlobal;
        $this->loadStats();
        
        if ($isGlobal) {
            Log::info('✅ Global QuickCheckIn Component Mounted');
        }
    }

    public function searchMember(AttendanceService $attendance)
    {
        if (trim((string) $this->member_code) === '') {
            return $this->showOnce(__('⚠️ يرجى إدخال كود العضو'), 'warning');
        }

        $result = $attendance->checkIn($this->member_code, 'barcode');
        $this->member_code = '';

        if ($result->member) {
            $this->loadMemberData($result->member, $result->subscription);
        }

        [$message, $type] = match ($result->status) {
            CheckInResult::OK => [__('✅ تم تسجيل الحضور بنجاح لـ ').$result->member->full_name, 'success'],
            CheckInResult::NOT_FOUND => [__('⚠️ العضو غير موجود في النظام'), 'warning'],
            CheckInResult::MEMBER_BLOCKED => [__('⛔ حساب العضو موقوف — راجع الإدارة'), 'error'],
            CheckInResult::FROZEN => [__('❄️ اشتراك العضو مجمد حالياً'), 'error'],
            CheckInResult::NO_SUBSCRIPTION => [__('⛔ لا يوجد اشتراك ساري لهذا العضو'), 'error'],
            CheckInResult::ALREADY_CHECKED_IN => [__('ℹ️ العضو سجل حضوره اليوم الساعة ').$result->attendance->checkin_at->format('h:i A'), 'info'],
        };

        $this->showOnce($message, $type);

        if ($result->successful()) {
            $this->loadStats();
            $this->emit('attendanceRecorded');
        }

        if ($this->isGlobal && $result->member) {
            $this->emitTo('gym.quick-check-in', 'memberDataLoaded', ['member' => $this->member]);
        }
    }
    private function loadMemberData($member, $subscription)
    {
        $daysLeft = 0;
        $subscriptionStatus = 'active';
        
        if ($subscription && $subscription->end_date) {
            $endDate = Carbon::parse($subscription->end_date);
            $today = Carbon::today();
            
            if ($endDate->gte($today)) {
                $daysLeft = $today->diffInDays($endDate);
                if ($daysLeft <= 3) {
                    $subscriptionStatus = 'expired';
                } elseif ($daysLeft <= 7) {
                    $subscriptionStatus = 'warning';
                }
            } else {
                $daysLeft = -$today->diffInDays($endDate);
                $subscriptionStatus = 'expired';
            }
        } else {
            $subscriptionStatus = 'expired';
        }

        $lastVisit = Attendance::where('member_id', $member->id)
            ->whereDate('checkin_at', '<', Carbon::today())
            ->latest('checkin_at')
            ->first();

        $this->member = [
            'name' => $member->first_name . ' ' . $member->last_name,
            'code' => $member->code,
            'status' => $member->status ?? 'active',
            'photo' => $member->photo ?? null,
            'plan' => $subscription ? ($subscription->plan->name ?? __('غير محدد')) : __('لا يوجد اشتراك'),
            'start_date' => $subscription ? Carbon::parse($subscription->start_date)->format('Y-m-d') : '-',
            'end_date' => $subscription ? Carbon::parse($subscription->end_date)->format('Y-m-d') : '-',
            'days_left' => $daysLeft,
            'subscription_status' => $subscriptionStatus,
            'trainer' => $subscription && $subscription->trainer ? trim($subscription->trainer->first_name.' '.$subscription->trainer->last_name) : __('لا يوجد'),
            'phone' => $member->phone ?? '-',
            'last_visit' => $lastVisit ? $lastVisit->checkin_at->format('Y-m-d h:i A') : __('لا توجد زيارات سابقة'),
        ];
    }

    private function showOnce($message, $type)
    {
        $now = microtime(true);
        
        if ($this->lastMessage === $message && 
            $this->lastMessageTime && 
            ($now - $this->lastMessageTime < 3)) {
            return;
        }

        $this->lastMessage = $message;
        $this->lastMessageTime = $now;

        $this->dispatchBrowserEvent('show-toast', [
            'message' => $message,
            'type' => $type
        ]);
    }

    public function clearMember()
    {
        $this->reset(['member', 'member_code']);
    }

    private function loadStats()
    {
        $today = Carbon::today();
        
        try {
            $this->stats = [
                'today' => Attendance::whereBetween('checkin_at', [$today->copy()->startOfDay(), $today->copy()->endOfDay()])->count(),
                'active_members' => Member::where('status', 'active')->count(),
                'active_subscriptions' => MemberSubscription::where('status', 'active')
                    ->where('end_date', '>=', $today)
                    ->count(),
            ];
        } catch (\Exception $e) {
            Log::error('Stats Error: ' . $e->getMessage());
            $this->stats = [
                'today' => 0,
                'active_members' => 0,
                'active_subscriptions' => 0
            ];
        }
    }

    public function refreshStats()
    {
        $this->loadStats();
    }
    
    /**
     * ✅ استقبال بيانات العضو من Global component
     */
    public function handleMemberDataLoaded($data)
    {
        if (!$this->isGlobal && isset($data['member'])) {
            $this->member = $data['member'];
            Log::info('✅ Member data received in visible component');
        }
    }

    public function render()
    {
        // ✅ لو الكومبوننت Global (مخفي)، نرجع view فاضي
        if ($this->isGlobal) {
            return <<<'HTML'
            <div style="display: none;" wire:ignore></div>
            HTML;
        }
        
        $recentAttendances = Attendance::with('member:id,first_name,last_name,code,photo,phone,status,gender')
            ->latest('checkin_at')
            ->take(8)
            ->get();

        return view('livewire.gym.quick-checkin', [
            'recentAttendances' => $recentAttendances
        ]);
    }
}