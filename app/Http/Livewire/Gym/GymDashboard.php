<?php

namespace App\Http\Livewire\Gym;

use Livewire\Component;
use App\Models\Gym\Member;
use App\Models\Gym\Subscription;

class GymDashboard extends Component
{
    public $activeTab = 'overview';
    public $stats = [];
    public $componentKey = 'overview-1';

    // ✅ لتفعيل الباركود من أي مكان
    protected $listeners = [
        'globalBarcodeScanned' => 'handleGlobalBarcode'
    ];

    public function mount()
    {
        $this->loadStats();
    }

    /**
     * ✅ التعامل مع تغيير التبويبات
     */
    public function changeTab($tab)
    {
        if ($this->activeTab === $tab) {
            return;
        }

        $this->activeTab = $tab;
        $this->componentKey = $tab . '-' . uniqid();

        // إرسال الحدث للواجهة الأمامية (JS)
        $this->dispatchBrowserEvent('tab-changed', [
            'tab' => $tab,
            'timestamp' => now()->timestamp
        ]);

        // إرسال حدث إلى Livewire frontend listeners
        $this->emit('tabChanged', $tab);
    }

    /**
     * 📊 تحميل الإحصائيات العامة للوحة التحكم
     */
    public function loadStats()
    {
        $this->stats = [
            'active_members' => Member::where('status', 'active')->count(),
            'today_checkins' => rand(0, 30),
            'month_revenue' => 15000,
            'classes_today' => rand(1, 5),
        ];
    }

    /**
     * ✅ استقبال الباركود من أي تاب (لو استخدم مستقبلاً)
     */
    public function handleGlobalBarcode($code)
    {
        // هنا فقط نرسل الكود إلى الكومبوننت المخفي QuickCheckIn
        $this->emitTo('gym.quick-check-in', 'handleGlobalBarcode', $code);
    }

    public function render()
    {
        return view('livewire.gym.gym-dashboard');
    }
}