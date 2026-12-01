<?php

namespace App\Http\Livewire\Gym;

use App\Models\Gym\Attendance;
use App\Models\Gym\GymClass;
use App\Models\Gym\Member;
use App\Models\Gym\Payment;
use App\Support\GymPermissions;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class GymDashboard extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = GymPermissions::DASHBOARD;

    public $activeTab = 'overview';
    public $stats = [];
    public $componentKey = 'overview-1';

    protected $queryString = ['activeTab' => ['as' => 'tab']];

    protected $listeners = [
        'globalBarcodeScanned' => 'handleGlobalBarcode',
    ];

    public function mount()
    {
        $allowed = $this->allowedTabs();
        $requested = request()->query('tab', $this->activeTab);
        $this->activeTab = in_array($requested, $allowed, true) ? $requested : ($allowed[0] ?? null);
        $this->componentKey = $this->activeTab.'-1';
        $this->loadStats();
    }

    /** Tabs the current user may open (keys of GymPermissions::TABS). */
    public function allowedTabs(): array
    {
        $user = Auth::user();

        return array_keys(array_filter(GymPermissions::TABS, fn ($permission) => $user->can($permission)));
    }

    public function changeTab($tab)
    {
        if ($this->activeTab === $tab) {
            return;
        }

        abort_unless(in_array($tab, $this->allowedTabs(), true), 403);

        $this->activeTab = $tab;
        $this->componentKey = $tab.'-'.uniqid();

        $this->dispatchBrowserEvent('tab-changed', ['tab' => $tab, 'timestamp' => now()->timestamp]);
        $this->emit('tabChanged', $tab);
    }

    public function loadStats()
    {
        $this->stats = [
            'active_members' => Member::where('status', 'active')->count(),
            'today_checkins' => Attendance::whereBetween('checkin_at', [today()->startOfDay(), today()->endOfDay()])->count(),
            'month_revenue' => (float) Payment::whereBetween('date', [today()->startOfMonth()->toDateString(), today()->endOfMonth()->toDateString()])->sum('amount'),
            'classes_today' => GymClass::where('weekday', today()->englishDayOfWeek)->count(),
        ];
    }

    public function handleGlobalBarcode($code)
    {
        $this->emitTo('gym.quick-check-in', 'handleGlobalBarcode', $code);
    }

    public function render()
    {
        return view('livewire.gym.gym-dashboard', ['allowedTabs' => $this->allowedTabs()]);
    }
}
