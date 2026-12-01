@php
    $ar = app()->getLocale() === 'ar';
    $t = fn ($a, $e) => $ar ? $a : $e;
    $cur = $ar ? 'ج.م' : 'EGP';
    $money = fn ($v) => number_format((float) $v, 2) . ' ' . $cur;
    $methodLabels = ['cash' => $t('نقدي', 'Cash'), 'card' => $t('بطاقة', 'Card'), 'bank' => $t('تحويل بنكي', 'Bank transfer')];
    $periods = ['today' => $t('اليوم', 'Today'), 'week' => $t('الأسبوع', 'Week'), 'month' => $t('الشهر', 'Month'), 'quarter' => $t('3 شهور', 'Quarter'), 'year' => $t('السنة', 'Year')];
    $maxMethod = max(1, (float) $r['revenue']['byMethod']->max('total'));
    $maxCat = max(1, (float) $r['expenses']['byCategory']->max('total'));
    $maxDay = max(1, max(array_column($r['attendance']['weekdays'], 'value')));
    $maxPlan = max(1, max(array_column($r['plans']['items'], 'revenue') ?: [0]));
    $maxPt = max(1, max(array_column($r['pt']['items'], 'revenue') ?: [0]));
    $maxStaff = max(1, max(array_column($r['staff']['items'], 'revenue') ?: [0]));
    $daily = $r['revenue']['daily'];
    $maxDaily = max(1, (float) ($daily->max() ?? 0));
@endphp

<div>
    {{-- Toolbar --}}
    <div class="id-panel mb-3 id-anim id-no-print">
        <div class="id-panel__body d-flex flex-wrap align-items-center gap-3">
            <div class="id-filter" role="group">
                @foreach ($periods as $key => $label)
                    <button type="button" class="{{ $period === $key ? 'is-active' : '' }}" wire:click="setPeriod('{{ $key }}')">{{ $label }}</button>
                @endforeach
            </div>
            <div class="d-flex align-items-center gap-2">
                <input type="date" class="form-control form-control-sm" wire:model.lazy="date_from" aria-label="{{ $t('من', 'From') }}">
                <i class="ri-arrow-{{ $ar ? 'left' : 'right' }}-line text-muted"></i>
                <input type="date" class="form-control form-control-sm" wire:model.lazy="date_to" aria-label="{{ $t('إلى', 'To') }}">
            </div>
            <button type="button" class="btn btn-secondary ms-auto" onclick="window.print()"><i class="ri-printer-line"></i>{{ $t('طباعة', 'Print') }}</button>
        </div>
        <div wire:loading.delay class="px-3 pb-2 w-100"><div class="progress"><div class="progress-bar progress-bar-striped progress-bar-animated w-100"></div></div></div>
    </div>

    {{-- Headline KPIs --}}
    <div class="row g-3 mb-3 id-stagger">
        <div class="col-6 col-xl-3"><div class="id-kpi id-kpi--hero"><div class="id-kpi__top"><span class="id-kpi__label">{{ $t('الإيرادات', 'Revenue') }}</span><span class="id-kpi__icon tone-ink"><i class="ri-money-dollar-circle-line"></i></span></div><div class="id-kpi__value">{{ number_format($r['pnl']['revenue']) }}<small>{{ $cur }}</small></div></div></div>
        <div class="col-6 col-xl-3"><div class="id-kpi"><div class="id-kpi__top"><span class="id-kpi__label">{{ $t('المصروفات', 'Expenses') }}</span><span class="id-kpi__icon tone-danger"><i class="ri-arrow-down-circle-line"></i></span></div><div class="id-kpi__value">{{ number_format($r['pnl']['expenses']) }}<small>{{ $cur }}</small></div></div></div>
        <div class="col-6 col-xl-3"><div class="id-kpi"><div class="id-kpi__top"><span class="id-kpi__label">{{ $t('صافي الربح', 'Net profit') }}</span><span class="id-kpi__icon {{ $r['pnl']['net'] >= 0 ? 'tone-success' : 'tone-danger' }}"><i class="ri-line-chart-line"></i></span></div><div class="id-kpi__value">{{ number_format($r['pnl']['net']) }}<small>{{ $cur }}</small></div><div class="id-kpi__foot">{{ $t('هامش', 'Margin') }} {{ $r['pnl']['margin'] }}%</div></div></div>
        <div class="col-6 col-xl-3"><div class="id-kpi"><div class="id-kpi__top"><span class="id-kpi__label">{{ $t('الزيارات', 'Visits') }}</span><span class="id-kpi__icon tone-info"><i class="ri-walk-line"></i></span></div><div class="id-kpi__value">{{ number_format($r['movement']['visits']) }}</div><div class="id-kpi__foot">{{ $r['movement']['unique_visitors'] }} {{ $t('عضو مختلف', 'unique members') }}</div></div></div>
    </div>

    <div class="row g-3 id-stagger">
        {{-- 1. Revenue --}}
        <div class="col-lg-6">
            <x-irondesk.report-card :title="$t('تقرير الإيرادات', 'Revenue report')" icon="ri-money-dollar-box-line" :subtitle="$t('حسب طريقة الدفع والأيام', 'By payment method and day')" export="revenue">
                @forelse ($r['revenue']['byMethod'] as $row)
                    <div class="id-hbar">
                        <div class="id-hbar__row"><span>{{ $methodLabels[$row->method] ?? $row->method }} <span class="text-muted">({{ $row->n }})</span></span><span>{{ $money($row->total) }}</span></div>
                        <div class="id-hbar__track"><div class="id-hbar__fill" style="width: {{ $row->total / $maxMethod * 100 }}%"></div></div>
                    </div>
                @empty
                    <x-irondesk.empty-state icon="money" :title="$t('لا توجد إيرادات في هذه الفترة', 'No revenue in this period')" />
                @endforelse
                @if ($daily->count() > 1)
                    <div class="id-bars id-bars--sm mt-3">
                        @foreach ($daily->take(-31) as $date => $total)
                            <div class="id-bars__col" title="{{ $date }} · {{ number_format($total) }}">
                                <div class="id-bars__bar" style="height: {{ max(2, $total / $maxDaily * 100) }}%"></div>
                                <span class="id-bars__lbl">{{ \Carbon\Carbon::parse($date)->format('d') }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
                <x-slot name="footer"><span>{{ $t('إجمالي المقبوضات', 'Total collected') }}</span><strong>{{ $money($r['revenue']['total']) }}</strong></x-slot>
            </x-irondesk.report-card>
        </div>

        {{-- 2. Expenses --}}
        <div class="col-lg-6">
            <x-irondesk.report-card :title="$t('تقرير المصروفات', 'Expenses report')" icon="ri-wallet-3-line" :subtitle="$t('حسب التصنيف', 'By category')" export="expenses">
                @forelse ($r['expenses']['byCategory'] as $row)
                    <div class="id-hbar">
                        <div class="id-hbar__row"><span>{{ __('gym_trans.' . $row->category) !== 'gym_trans.' . $row->category ? __('gym_trans.' . $row->category) : $row->category }} <span class="text-muted">({{ $row->n }})</span></span><span>{{ $money($row->total) }}</span></div>
                        <div class="id-hbar__track"><div class="id-hbar__fill id-hbar__fill--ink" style="width: {{ $row->total / $maxCat * 100 }}%"></div></div>
                    </div>
                @empty
                    <x-irondesk.empty-state icon="money" :title="$t('لا توجد مصروفات في هذه الفترة', 'No expenses in this period')" />
                @endforelse
                <x-slot name="footer"><span>{{ $t('إجمالي المصروفات', 'Total expenses') }}</span><strong>{{ $money($r['expenses']['total']) }}</strong></x-slot>
            </x-irondesk.report-card>
        </div>

        {{-- 3. P&L --}}
        <div class="col-lg-4">
            <x-irondesk.report-card :title="$t('الأرباح والخسائر', 'Profit & loss')" icon="ri-scales-3-line" export="pnl">
                <ul class="id-list">
                    <li><span class="id-kpi__icon tone-success" style="width:2rem;height:2rem;font-size:1rem"><i class="ri-arrow-up-line"></i></span><span class="id-list__main">{{ $t('الإيرادات', 'Revenue') }}</span><span class="id-list__end">{{ $money($r['pnl']['revenue']) }}</span></li>
                    <li><span class="id-kpi__icon tone-danger" style="width:2rem;height:2rem;font-size:1rem"><i class="ri-arrow-down-line"></i></span><span class="id-list__main">{{ $t('المصروفات', 'Expenses') }}</span><span class="id-list__end">− {{ $money($r['pnl']['expenses']) }}</span></li>
                    <li><span class="id-kpi__icon tone-ink" style="width:2rem;height:2rem;font-size:1rem"><i class="ri-equal-line"></i></span><span class="id-list__main">{{ $t('صافي الربح', 'Net profit') }}</span><span class="id-list__end {{ $r['pnl']['net'] >= 0 ? 'text-success' : 'text-danger' }}">{{ $money($r['pnl']['net']) }}</span></li>
                </ul>
                <div class="mt-3">
                    <div class="id-hbar__row"><span>{{ $t('هامش الربح', 'Profit margin') }}</span><span>{{ $r['pnl']['margin'] }}%</span></div>
                    <div class="id-hbar__track"><div class="id-hbar__fill" style="width: {{ max(0, min(100, $r['pnl']['margin'])) }}%"></div></div>
                </div>
            </x-irondesk.report-card>
        </div>

        {{-- 4. Membership movement --}}
        <div class="col-lg-4">
            <x-irondesk.report-card :title="$t('حركة العضويات', 'Membership movement')" icon="ri-exchange-line" export="movement">
                <div class="row g-2 text-center">
                    @foreach ([
                        ['new_members', $t('أعضاء جدد', 'New members'), 'ri-user-add-line', 'tone-primary'],
                        ['new_subs', $t('اشتراكات جديدة', 'New memberships'), 'ri-vip-crown-line', 'tone-success'],
                        ['expired', $t('انتهت', 'Expired'), 'ri-close-circle-line', 'tone-danger'],
                        ['frozen', $t('مجمدة حالياً', 'Frozen now'), 'ri-snowy-line', 'tone-info'],
                    ] as [$k, $label, $icon, $tone])
                        <div class="col-6">
                            <div class="p-3 rounded-2" style="background: var(--id-surface-2)">
                                <span class="id-kpi__icon {{ $tone }} mx-auto mb-2"><i class="{{ $icon }}"></i></span>
                                <div class="fw-bold fs-5" style="color: var(--id-ink)">{{ number_format($r['movement'][$k]) }}</div>
                                <div class="small text-muted">{{ $label }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-irondesk.report-card>
        </div>

        {{-- 5. Attendance --}}
        <div class="col-lg-4">
            <x-irondesk.report-card :title="$t('الحضور حسب اليوم', 'Attendance by weekday')" icon="ri-calendar-check-line" export="attendance">
                <div class="id-bars id-bars--sm">
                    @foreach ($r['attendance']['weekdays'] as $i => $day)
                        <div class="id-bars__col" title="{{ $day['value'] }}">
                            <span class="id-bars__val">{{ $day['value'] }}</span>
                            <div class="id-bars__bar {{ $day['value'] === $maxDay && $maxDay > 1 ? 'is-accent' : '' }}" style="height: {{ max(2, $day['value'] / $maxDay * 100) }}%; animation-delay: {{ $i * 50 }}ms"></div>
                            <span class="id-bars__lbl">{{ $day['label'] }}</span>
                        </div>
                    @endforeach
                </div>
                <x-slot name="footer"><span>{{ $t('أكثر يوم ازدحاماً', 'Busiest day') }}</span><strong>{{ collect($r['attendance']['weekdays'])->sortByDesc('value')->first()['label'] }}</strong></x-slot>
            </x-irondesk.report-card>
        </div>

        {{-- 6. Plans --}}
        <div class="col-lg-6">
            <x-irondesk.report-card :title="$t('مبيعات الباقات', 'Plan sales')" icon="ri-vip-crown-2-line" export="plans">
                @forelse ($r['plans']['items'] as $plan)
                    <div class="id-hbar">
                        <div class="id-hbar__row"><span>{{ $plan['name'] }} <span class="text-muted">× {{ $plan['n'] }}</span></span><span>{{ $money($plan['revenue']) }}</span></div>
                        <div class="id-hbar__track"><div class="id-hbar__fill" style="width: {{ $plan['revenue'] / $maxPlan * 100 }}%"></div></div>
                    </div>
                @empty
                    <x-irondesk.empty-state icon="ri-vip-crown-line" :title="$t('لا توجد مبيعات باقات', 'No plan sales')" />
                @endforelse
            </x-irondesk.report-card>
        </div>

        {{-- 7. Receivables --}}
        <div class="col-lg-6">
            <x-irondesk.report-card :title="$t('المستحقات غير المحصلة', 'Outstanding receivables')" icon="ri-hand-coin-line" export="receivables">
                <ul class="id-list">
                    @forelse ($r['receivables']['items'] as $inv)
                        <li>
                            <span class="id-avatar id-avatar--sm" style="background: var(--id-danger)">{{ mb_substr($inv->member->first_name ?? '?', 0, 1) }}</span>
                            <div class="min-w-0"><div class="id-list__main text-truncate">{{ $inv->member->full_name ?? '-' }}</div><div class="id-list__meta">{{ $inv->invoice_number }} · {{ $inv->member->phone ?? '' }}</div></div>
                            <span class="id-list__end text-danger">{{ $money($inv->remaining_amount) }}</span>
                        </li>
                    @empty
                        <x-irondesk.empty-state icon="money" :title="$t('لا توجد مستحقات', 'Nothing outstanding')" />
                    @endforelse
                </ul>
                <x-slot name="footer"><span>{{ $t('إجمالي المستحقات', 'Total receivables') }}</span><strong>{{ $money($r['receivables']['total']) }}</strong></x-slot>
            </x-irondesk.report-card>
        </div>

        {{-- 8. PT --}}
        <div class="col-lg-6">
            <x-irondesk.report-card :title="$t('التدريب الخاص حسب المدرب', 'Personal training by trainer')" icon="ri-boxing-line" export="pt">
                @forelse ($r['pt']['items'] as $row)
                    <div class="id-hbar">
                        <div class="id-hbar__row"><span>{{ $row['name'] }} <span class="text-muted">× {{ $row['n'] }}</span></span><span>{{ $money($row['revenue']) }}</span></div>
                        <div class="id-hbar__track"><div class="id-hbar__fill id-hbar__fill--ink" style="width: {{ $row['revenue'] / $maxPt * 100 }}%"></div></div>
                    </div>
                @empty
                    <x-irondesk.empty-state icon="ri-boxing-line" :title="$t('لا توجد مبيعات تدريب خاص', 'No PT sales')" />
                @endforelse
            </x-irondesk.report-card>
        </div>

        {{-- 9. Staff --}}
        <div class="col-lg-6">
            <x-irondesk.report-card :title="$t('أداء فريق المبيعات', 'Sales team performance')" icon="ri-medal-line" export="staff">
                <ul class="id-list">
                    @forelse ($r['staff']['items'] as $i => $row)
                        <li>
                            <span class="id-avatar id-avatar--sm" style="{{ $i ? 'background: var(--id-secondary)' : '' }}">{{ $i + 1 }}</span>
                            <div class="min-w-0 flex-grow-1">
                                <div class="id-list__main">{{ $row['name'] }}</div>
                                <div class="id-hbar__track mt-1"><div class="id-hbar__fill" style="width: {{ $row['revenue'] / $maxStaff * 100 }}%"></div></div>
                            </div>
                            <span class="id-list__end">{{ $money($row['revenue']) }}<div class="id-list__meta">{{ $row['n'] }} {{ $t('فاتورة', 'invoices') }}</div></span>
                        </li>
                    @empty
                        <x-irondesk.empty-state icon="users" :title="$t('لا توجد مبيعات', 'No sales')" />
                    @endforelse
                </ul>
            </x-irondesk.report-card>
        </div>
    </div>
</div>
