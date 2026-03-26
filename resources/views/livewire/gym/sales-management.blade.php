<div dir="rtl">

    {{-- ✅ التنبيهات --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 mb-3">
            <i class="ri-check-double-line me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 mb-3">
            <i class="ri-error-warning-line me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <style>
        h5 {
            color: #fff !important;
        }
    </style>
    {{-- 🎯 الفلاتر (تظهر فقط لو مش في تبويب البيع الجديد) --}}
    @if ($innerTab !== 'create_subscription')
        <div class="card mb-3 border-0 shadow-sm rounded-4">
            <div class="card-body">
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">{{ __('gym_trans.from_date') }}</label>
                        <input type="date" wire:model="salesFilter.from_date" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">{{ __('gym_trans.to_date') }}</label>
                        <input type="date" wire:model="salesFilter.to_date" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">{{ __('gym_trans.sales_person') }}</label>
                        <select wire:model="salesFilter.sales_person" class="form-select">
                            <option value="">{{ __('gym_trans.all') }}</option>
                            @foreach ($salesPeople as $person)
                                <option value="{{ $person->id }}">{{ $person->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 text-end">
                        <button wire:click="loadSalesData" class="btn btn-primary px-4">
                            <i class="ri-search-line"></i> {{ __('gym_trans.search') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- 📊 التابات الداخلية --}}
    <ul class="nav nav-pills mb-3">
        <li class="nav-item">
            <button class="nav-link {{ $innerTab === 'subscriptions' ? 'active' : '' }}"
                wire:click="setInnerTab('subscriptions')">
                💳 {{ __('gym_trans.subscriptions_tab') }}
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link {{ $innerTab === 'manage_private_plan' ? 'active' : '' }}"
                wire:click="setInnerTab('manage_private_plan')">
                ⚙️ إدارة الخطط الخاصة
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link {{ $innerTab === 'classes' ? 'active' : '' }}" wire:click="setInnerTab('classes')">
                🕒 {{ __('gym_trans.classes_tab') }}
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link {{ $innerTab === 'payments' ? 'active' : '' }}"
                wire:click="setInnerTab('payments')">
                💰 {{ __('gym_trans.payments_tab') }}
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link {{ $innerTab === 'create_subscription' ? 'active' : '' }}"
                wire:click="setInnerTab('create_subscription')">
                🧾 {{ __('gym_trans.create_subscription_tab') }}
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link {{ $innerTab === 'create_PrivatePlanSale' ? 'active' : '' }}"
                wire:click="setInnerTab('create_PrivatePlanSale')">
                🧾 {{ __('gym_trans.create_PrivatePlanSale_tab') }}
            </button>
        </li>
    </ul>

    {{-- 🧱 محتوى التبويبات --}}
    @if ($innerTab === 'create_subscription')
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-success text-white rounded-top">
                <h5 class="mb-0"><i class="ri-hand-coin-line me-2"></i> {{ __('gym_trans.create_subscription_tab') }}
                </h5>
            </div>
            <div class="card-body">
                @livewire('gym.create-subscription-sale', [], key('create-subscription-sale'))
            </div>
        </div>
    @elseif ($innerTab === 'manage_private_plan')
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body">
                @livewire('gym.manage-private-plan-sales', [], key('manage-private-plan-sales'))
            </div>
        </div>
    @elseif ($innerTab === 'create_PrivatePlanSale')
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-success text-white rounded-top">
                <h5 class="mb-0"><i class="ri-hand-coin-line me-2"></i>
                    {{ __('gym_trans.create_PrivatePlanSale_tab') }}
                </h5>
            </div>
            <div class="card-body">
                @livewire('gym.create-private-plan-sale', [], key('create-private-plan-sale'))
            </div>
        </div>
    @else
        {{-- 📋 عرض البيانات --}}
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div
                class="card-header bg-primary text-white d-flex justify-content-between align-items-center rounded-top">
                <h5 class="mb-0">
                    <i class="ri-bar-chart-box-line me-2"></i> {{ __('gym_trans.sales_overview') }}
                </h5>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>{{ __('gym_trans.member') }}</th>
                            <th>{{ __('gym_trans.sales_person') }}</th>
                            <th>{{ __('gym_trans.plan') }}</th>
                            <th>{{ __('gym_trans.payment_status') }}</th>
                            <th>{{ __('gym_trans.amount') }}</th>
                            <th>{{ __('gym_trans.created_at') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($salesRecords as $index => $record)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if (isset($record->member_id))
                                        {{ \App\Models\gym\Member::find($record->member_id)?->full_name ?? '-' }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $record->sales_person ?? '-' }}</td>
                                <td>
                                    @if (isset($record->plan_id))
                                        {{ \App\Models\gym\SubscriptionPlan::find($record->plan_id)?->getNameTrans() ?? '-' }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $status = $record->payment_status ?? 'unpaid';
                                        $badgeColor = match ($status) {
                                            'paid' => 'success',
                                            'partial' => 'warning',
                                            'unpaid' => 'danger',
                                            default => 'secondary',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $badgeColor }}">{{ __($status) }}</span>
                                </td>
                                <td>{{ number_format($record->total ?? ($record->price ?? 0), 2) }}</td>
                                <td>{{ $record->created_at ? \Carbon\Carbon::parse($record->created_at)->format('Y-m-d') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">
                                    <i class="ri-information-line me-1"></i> {{ __('gym_trans.no_data') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
