<?php

namespace App\Http\Livewire\Gym;

use Livewire\Component;
use App\Models\Gym\Member;
use App\Models\Gym\MemberSubscription;
use App\Models\Gym\Attendance;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class QuickCheckIn extends Component
{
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

    protected $messages = [
        'member_code.required' => 'يرجى إدخال كود العضو',
        'member_code.min' => 'كود العضو يجب أن يكون 5 أحرف على الأقل',
    ];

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

    public function searchMember()
    {
        if (empty($this->member_code)) {
            return $this->showOnce('⚠️ يرجى إدخال كود العضو', 'warning');
        }

        $code = strtoupper(trim($this->member_code));
        Log::info('🔍 Searching for member: ' . $code . ' | isGlobal: ' . ($this->isGlobal ? 'true' : 'false'));
        
        $member = Member::where('code', $code)->first();

        if (!$member) {
            $this->showOnce('⚠️ العضو غير موجود في النظام', 'warning');
            $this->member_code = '';
            return;
        }

        $subscription = MemberSubscription::where('member_id', $member->id)
            ->where('status', 'active')
            ->where('end_date', '>=', Carbon::today())
            ->latest()
            ->first();

        if (!$subscription) {
            $this->showOnce('⛔ لا يوجد اشتراك ساري لهذا العضو', 'error');
            // ✅ نعرض بيانات العضو دائماً
            $this->loadMemberData($member, null);
            $this->member_code = '';
            
            // ✅ لو في Global component، أرسل البيانات للكومبوننت الظاهر
            if ($this->isGlobal) {
                $this->emitTo('gym.quick-check-in', 'memberDataLoaded', [
                    'member' => $this->member
                ]);
            }
            return;
        }

        $todayAttendance = Attendance::where('member_id', $member->id)
            ->whereDate('checkin_at', Carbon::today())
            ->first();

        if ($todayAttendance) {
            $time = $todayAttendance->checkin_at->format('h:i A');
            $this->showOnce("ℹ️ العضو سجل حضوره اليوم الساعة {$time}", 'info');
            // ✅ نعرض بيانات العضو دائماً
            $this->loadMemberData($member, $subscription);
            $this->member_code = '';
            
            // ✅ لو في Global component، أرسل البيانات للكومبوننت الظاهر
            if ($this->isGlobal) {
                $this->emitTo('gym.quick-check-in', 'memberDataLoaded', [
                    'member' => $this->member
                ]);
            }
            return;
        }

        try {
            Attendance::create([
                'member_id' => $member->id,
                'checkin_at' => Carbon::now(),
                'source' => 'barcode',
            ]);

            // ✅ نعرض بيانات العضو دائماً
            $this->loadMemberData($member, $subscription);
            
            $this->showOnce('✅ تم تسجيل الحضور بنجاح لـ ' . $member->first_name . ' ' . $member->last_name, 'success');
            $this->loadStats();
            $this->member_code = '';
            $this->emit('attendanceRecorded');
            
            // ✅ لو في Global component، أرسل البيانات للكومبوننت الظاهر
            if ($this->isGlobal) {
                $this->emitTo('gym.quick-check-in', 'memberDataLoaded', [
                    'member' => $this->member
                ]);
            }
            
            Log::info('✅ Attendance recorded for: ' . $member->code);

        } catch (\Exception $e) {
            $this->showOnce('❌ حدث خطأ أثناء تسجيل الحضور', 'error');
            Log::error('Attendance Error: ' . $e->getMessage());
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
            'plan' => $subscription ? ($subscription->plan->name ?? 'غير محدد') : 'لا يوجد اشتراك',
            'start_date' => $subscription ? Carbon::parse($subscription->start_date)->format('Y-m-d') : '-',
            'end_date' => $subscription ? Carbon::parse($subscription->end_date)->format('Y-m-d') : '-',
            'days_left' => $daysLeft,
            'subscription_status' => $subscriptionStatus,
            'trainer' => $subscription && isset($subscription->trainer) ? $subscription->trainer->name : 'لا يوجد',
            'phone' => $member->phone ?? '-',
            'last_visit' => $lastVisit ? $lastVisit->checkin_at->format('Y-m-d h:i A') : 'لا توجد زيارات سابقة',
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
                'today' => Attendance::whereDate('checkin_at', $today)->count(),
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
        
        $recentAttendances = Attendance::with('member:id,first_name,last_name,code,photo,phone,status,gender,balance_due')
            ->latest('checkin_at')
            ->take(8)
            ->get();

        return view('livewire.gym.quick-checkin', [
            'recentAttendances' => $recentAttendances
        ]);
    }
}