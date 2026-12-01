<?php

namespace App\Http\Livewire\Gym;

use App\Support\GymPermissions;
use App\Support\Navigation;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

/** Module host: resolves which module the user may open and renders it. */
class GymDashboard extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = GymPermissions::DASHBOARD;

    public $activeTab = 'overview';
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
    }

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

        $module = Navigation::groupOf($tab)['modules'][$tab] ?? null;
        $this->dispatchBrowserEvent('tab-changed', ['tab' => $tab, 'title' => $module['label'] ?? $tab]);
        $this->emit('tabChanged', $tab);
    }

    public function handleGlobalBarcode($code)
    {
        $this->emitTo('gym.quick-check-in', 'handleGlobalBarcode', $code);
    }

    public function render()
    {
        return view('livewire.gym.gym-dashboard', [
            'group' => Navigation::groupOf($this->activeTab),
        ]);
    }
}
