@php
    $ar = app()->getLocale() === 'ar';
    $t = fn ($a, $e) => $ar ? $a : $e;
    $cur = $ar ? 'ج.م' : 'EGP';
    $maxRev = max(1, max(array_column($revenueSeries, 'value')));
    $maxChk = max(1, max(array_column($checkinSeries, 'value')));
    $mixTotal = max(1, array_sum(array_column($statusMix, 'value')));
    $acc = 0;
    $stops = [];
    foreach ($statusMix as $slice) {
        $start = $acc / $mixTotal * 360;
        $acc += $slice['value'];
        $stops[] = "{$slice['color']} {$start}deg " . ($acc / $mixTotal * 360) . 'deg';
    }
    $donut = array_sum(array_column($statusMix, 'value')) ? 'conic-gradient(' . implode(',', $stops) . ')' : 'conic-gradient(var(--id-surface-2) 0deg 360deg)';
    $maxPlan = max(1, max(array_column($topPlans, 'count') ?: [0]));
@endphp

<div wire:poll.60s>
    {{-- Welcome strip --}}
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 id-anim">
        <div>
            <h2 class="h5 fw-bold mb-1">{{ $t('مرحباً', 'Welcome back') }}، {{ Auth::user()->name }} 👋</h2>
            <div class="text-muted small d-flex align-items-center gap-2"><span class="id-live-dot"></span>{{ $t('بيانات مباشرة — تحديث كل دقيقة', 'Live data — refreshes every minute') }}</div>
        </div>
        <div class="d-flex gap-2 id-no-print">
            @can(\App\Support\GymPermissions::ATTENDANCE)
                <a href="?tab=checkin" class="btn btn-secondary"><i class="ri-qr-scan-2-line"></i>{{ $t('تسجيل دخول', 'Check-in') }}</a>
            @endcan
            @can(\App\Support\GymPermissions::FINANCE)
                <a href="?tab=sales" class="btn btn-primary"><i class="ri-add-line"></i>{{ $t('اشتراك جديد', 'New membership') }}</a>
            @endcan
        </div>
    </div>

    {{-- KPI row --}}
    <div class="row g-3 mb-3 id-stagger">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="id-kpi id-kpi--hero id-lift">
                <div class="id-kpi__top"><span class="id-kpi__label">{{ $t('إيراد الشهر', 'Revenue this month') }}</span><span class="id-kpi__icon tone-ink"><i class="ri-money-dollar-circle-line"></i></span></div>
                <div class="id-kpi__value"><span data-count="{{ $kpis['revenue_month'] }}" data-decimals="0">0</span><small>{{ $cur }}</small></div>
                <div class="id-kpi__foot">
                    @if (! is_null($kpis['revenue_trend']))
                        <span class="id-trend id-trend--{{ $kpis['revenue_trend'] >= 0 ? 'up' : 'down' }}"><i class="ri-arrow-{{ $kpis['revenue_trend'] >= 0 ? 'up' : 'down' }}-line"></i>{{ abs($kpis['revenue_trend']) }}%</span>
                        {{ $t('مقارنة بنفس الفترة الشهر الماضي', 'vs same period last month') }}
                    @else
                        {{ $t('لا توجد بيانات للشهر الماضي', 'No data for last month') }}
                    @endif
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="id-kpi id-lift">
                <div class="id-kpi__top"><span class="id-kpi__label">{{ $t('صافي الربح', 'Net profit') }}</span><span class="id-kpi__icon {{ $kpis['net_month'] >= 0 ? 'tone-success' : 'tone-danger' }}"><i class="ri-line-chart-line"></i></span></div>
                <div class="id-kpi__value"><span data-count="{{ $kpis['net_month'] }}">0</span><small>{{ $cur }}</small></div>
                <div class="id-kpi__foot"><i class="ri-arrow-down-circle-line"></i>{{ $t('مصروفات', 'Expenses') }}: {{ number_format($kpis['expenses_month']) }} {{ $cur }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="id-kpi id-lift">
                <div class="id-kpi__top"><span class="id-kpi__label">{{ $t('الأعضاء النشطون', 'Active members') }}</span><span class="id-kpi__icon tone-primary"><i class="ri-team-line"></i></span></div>
                <div class="id-kpi__value" data-count="{{ $kpis['active_members'] }}">0</div>
                <div class="id-kpi__foot"><span class="id-trend id-trend--up"><i class="ri-user-add-line"></i>{{ $kpis['new_members'] }}</span>{{ $t('عضو جديد هذا الشهر', 'new this month') }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="id-kpi id-lift">
                <div class="id-kpi__top"><span class="id-kpi__label">{{ $t('حضور اليوم', 'Check-ins today') }}</span><span class="id-kpi__icon tone-info"><i class="ri-login-circle-line"></i></span></div>
                <div class="id-kpi__value" data-count="{{ $kpis['checkins_today'] }}">0</div>
                <div class="id-kpi__foot"><i class="ri-time-line"></i>{{ $t('متوسط آخر 14 يوم', '14-day avg') }}: {{ number_format(array_sum(array_column($checkinSeries, 'value')) / max(count($checkinSeries), 1), 1) }}</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="id-kpi id-lift">
                <div class="id-kpi__top"><span class="id-kpi__label">{{ $t('اشتراكات سارية', 'Active memberships') }}</span><span class="id-kpi__icon tone-success"><i class="ri-vip-crown-line"></i></span></div>
                <div class="id-kpi__value" data-count="{{ $kpis['active_subs'] }}">0</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="id-kpi id-lift">
                <div class="id-kpi__top"><span class="id-kpi__label">{{ $t('تنتهي خلال 7 أيام', 'Expiring in 7 days') }}</span><span class="id-kpi__icon tone-warning"><i class="ri-alarm-warning-line"></i></span></div>
                <div class="id-kpi__value" data-count="{{ $kpis['expiring'] }}">0</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="id-kpi id-lift">
                <div class="id-kpi__top"><span class="id-kpi__label">{{ $t('اشتراكات مجمدة', 'Frozen') }}</span><span class="id-kpi__icon tone-info"><i class="ri-snowy-line"></i></span></div>
                <div class="id-kpi__value" data-count="{{ $kpis['frozen'] }}">0</div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="id-kpi id-lift">
                <div class="id-kpi__top"><span class="id-kpi__label">{{ $t('مستحقات غير محصلة', 'Receivables') }}</span><span class="id-kpi__icon tone-danger"><i class="ri-hand-coin-line"></i></span></div>
                <div class="id-kpi__value"><span data-count="{{ $kpis['receivables'] }}">0</span><small>{{ $cur }}</small></div>
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="row g-3 mb-3 id-stagger">
        <div class="col-lg-7">
            <div class="id-panel">
                <div class="id-panel__head">
                    <h3 class="id-panel__title"><i class="ri-bar-chart-box-line"></i>{{ $t('الإيرادات — آخر 6 شهور', 'Revenue — last 6 months') }}</h3>
                    <span class="id-panel__sub">{{ $cur }}</span>
                </div>
                <div class="id-panel__body">
                    <div class="id-bars">
                        @foreach ($revenueSeries as $i => $point)
                            <div class="id-bars__col" title="{{ number_format($point['value']) }}">
                                <span class="id-bars__val">{{ $point['value'] >= 1000 ? number_format($point['value'] / 1000, 1).'k' : number_format($point['value']) }}</span>
                                <div class="id-bars__bar {{ $loop->last ? 'is-accent' : '' }}" style="height: {{ max(2, $point['value'] / $maxRev * 100) }}%; animation-delay: {{ $i * 60 }}ms"></div>
                                <span class="id-bars__lbl">{{ $point['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="id-panel__foot"><span>{{ $t('الإجمالي', 'Total') }}</span><strong>{{ number_format(array_sum(array_column($revenueSeries, 'value'))) }} {{ $cur }}</strong></div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="id-panel">
                <div class="id-panel__head"><h3 class="id-panel__title"><i class="ri-donut-chart-line"></i>{{ $t('حالة الاشتراكات', 'Membership status') }}</h3></div>
                <div class="id-panel__body d-flex align-items-center gap-4 flex-wrap justify-content-center">
                    <div class="id-donut" style="background: {{ $donut }}">
                        <div class="id-donut__center"><div><strong>{{ array_sum(array_column($statusMix, 'value')) }}</strong><span>{{ $t('اشتراك', 'total') }}</span></div></div>
                    </div>
                    <ul class="id-legend flex-grow-1" style="min-width: 150px">
                        @foreach ($statusMix as $slice)
                            <li><i style="background: {{ $slice['color'] }}"></i>{{ $slice['label'] }}<b>{{ $slice['value'] }} · {{ round($slice['value'] / $mixTotal * 100) }}%</b></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3 id-stagger">
        <div class="col-lg-7">
            <div class="id-panel">
                <div class="id-panel__head"><h3 class="id-panel__title"><i class="ri-calendar-check-line"></i>{{ $t('الحضور — آخر 14 يوم', 'Check-ins — last 14 days') }}</h3></div>
                <div class="id-panel__body">
                    <div class="id-bars id-bars--sm">
                        @foreach ($checkinSeries as $i => $point)
                            <div class="id-bars__col" title="{{ $point['value'] }}">
                                <span class="id-bars__val">{{ $point['value'] }}</span>
                                <div class="id-bars__bar {{ $point['today'] ? 'is-accent' : '' }}" style="height: {{ max(2, $point['value'] / $maxChk * 100) }}%; animation-delay: {{ $i * 30 }}ms"></div>
                                <span class="id-bars__lbl">{{ $point['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="id-panel">
                <div class="id-panel__head"><h3 class="id-panel__title"><i class="ri-trophy-line"></i>{{ $t('الباقات الأكثر مبيعاً', 'Top plans') }}</h3><span class="id-panel__sub">{{ $t('90 يوم', '90 days') }}</span></div>
                <div class="id-panel__body">
                    @forelse ($topPlans as $i => $plan)
                        <div class="id-hbar">
                            <div class="id-hbar__row"><span>{{ $plan['name'] }}</span><span>{{ $plan['count'] }} · {{ number_format($plan['revenue']) }} {{ $cur }}</span></div>
                            <div class="id-hbar__track"><div class="id-hbar__fill {{ $i ? 'id-hbar__fill--ink' : '' }}" style="width: {{ $plan['count'] / $maxPlan * 100 }}%; animation-delay: {{ $i * 80 }}ms"></div></div>
                        </div>
                    @empty
                        <x-irondesk.empty-state icon="ri-vip-crown-line" :title="$t('لا توجد مبيعات بعد', 'No sales yet')" />
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- Action lists --}}
    <div class="row g-3 id-stagger">
        <div class="col-lg-4">
            <div class="id-panel">
                <div class="id-panel__head"><h3 class="id-panel__title"><i class="ri-alarm-warning-line"></i>{{ $t('تجديدات قريبة', 'Renewals due') }}</h3><span class="badge bg-warning">{{ $kpis['expiring'] }}</span></div>
                <div class="id-panel__body">
                    <ul class="id-list">
                        @forelse ($expiringList as $sub)
                            <li>
                                <span class="id-avatar id-avatar--sm">{{ mb_substr($sub->member->first_name ?? '?', 0, 1) }}</span>
                                <div class="min-w-0"><div class="id-list__main text-truncate">{{ $sub->member->full_name ?? '-' }}</div><div class="id-list__meta">{{ $sub->plan->name ?? '-' }} · {{ $sub->member->phone }}</div></div>
                                <span class="id-list__end"><x-irondesk.status-badge status="warning" :label="$sub->end_date->isToday() ? $t('اليوم', 'Today') : $sub->end_date->diffForHumans()" /></span>
                            </li>
                        @empty
                            <x-irondesk.empty-state icon="calendar" :title="$t('لا توجد تجديدات هذا الأسبوع', 'No renewals this week')" />
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="id-panel">
                <div class="id-panel__head"><h3 class="id-panel__title"><i class="ri-shopping-bag-3-line"></i>{{ $t('آخر المبيعات', 'Recent sales') }}</h3></div>
                <div class="id-panel__body">
                    <ul class="id-list">
                        @forelse ($recentSales as $sale)
                            <li>
                                <span class="id-kpi__icon tone-primary" style="width:2rem;height:2rem;font-size:1rem"><i class="ri-receipt-line"></i></span>
                                <div class="min-w-0"><div class="id-list__main text-truncate">{{ $sale->member->full_name ?? '-' }}</div><div class="id-list__meta">{{ $sale->subscription->plan->name ?? $sale->invoice_number }} · {{ $sale->created_at->diffForHumans() }}</div></div>
                                <span class="id-list__end">{{ number_format($sale->total) }}<div><x-irondesk.status-badge :status="$sale->payment_status" /></div></span>
                            </li>
                        @empty
                            <x-irondesk.empty-state icon="money" :title="$t('لا توجد مبيعات', 'No sales yet')" />
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="id-panel">
                <div class="id-panel__head"><h3 class="id-panel__title"><i class="ri-login-circle-line"></i>{{ $t('آخر الحضور', 'Latest check-ins') }}</h3></div>
                <div class="id-panel__body">
                    <ul class="id-list">
                        @forelse ($recentCheckins as $visit)
                            <li>
                                <span class="id-avatar id-avatar--sm" style="background: var(--id-secondary)">{{ mb_substr($visit->member->first_name ?? '?', 0, 1) }}</span>
                                <div class="min-w-0"><div class="id-list__main text-truncate">{{ $visit->member->full_name ?? '-' }}</div><div class="id-list__meta">#{{ $visit->member->code ?? '' }}</div></div>
                                <span class="id-list__end text-muted small">{{ $visit->checkin_at->format('h:i A') }}<div class="id-list__meta">{{ $visit->checkin_at->isToday() ? $t('اليوم', 'Today') : $visit->checkin_at->format('d/m') }}</div></span>
                            </li>
                        @empty
                            <x-irondesk.empty-state icon="calendar" :title="$t('لا توجد زيارات', 'No visits yet')" />
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
