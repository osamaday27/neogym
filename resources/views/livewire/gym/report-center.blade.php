<div class="container-fluid">

    {{-- Alerts --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3">
            <i class="ri-checkbox-circle-line me-1"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3">
            <i class="ri-error-warning-line me-1"></i>
            <strong>{{ __('gym_trans.form_errors_title') }}</strong>
            <ul class="mb-0 mt-2 small">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ====== تنسيقات بسيطة للصفحة ====== --}}
    <style>
        .kpi-tile {
            border-radius: 1.25rem;
            color: #fff;
            padding: 1rem 1.25rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: 0 6px 18px rgba(242, 246, 255, 0.12);
        }

        .kpi-tile .kpi-label {
            font-size: 0.85rem;
            opacity: .92;
        }

        .kpi-tile .kpi-value {
            font-size: 1.4rem;
            font-weight: 700;
        }

        .kpi-icon-circle {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .16);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: .4rem;
        }

        .card-soft-header {
            background: #f8fafc;
            border-bottom: 1px solid rgba(15, 23, 42, .06);
        }
    </style>

    {{-- صف الكروت الملونة (زي صفحة الأعضاء) --}}
    <div class="row g-3 mb-3">
        {{-- إجمالي الإيرادات --}}
        <div class="col-md-3 col-sm-6">
            <div class="kpi-tile" style="background: #22c55e;">
                <div class="kpi-icon-circle">
                    <i class="ri-bank-card-line"></i>
                </div>
                <div class="kpi-label mb-1">
                    {{ __('gym_trans.kpi_total_revenue') ?? 'إجمالي الإيرادات' }}
                </div>
                <div class="kpi-value">
                    {{ number_format($total_revenue, 2) }}
                </div>
            </div>
        </div>

        {{-- إجمالي المصروفات --}}
        <div class="col-md-3 col-sm-6">
            <div class="kpi-tile" style="background: #f97316;">
                <div class="kpi-icon-circle">
                    <i class="ri-wallet-3-line"></i>
                </div>
                <div class="kpi-label mb-1">
                    {{ __('gym_trans.kpi_total_expenses') ?? 'إجمالي المصروفات' }}
                </div>
                <div class="kpi-value">
                    {{ number_format($total_expenses, 2) }}
                </div>
            </div>
        </div>

        {{-- صافي النقدية --}}
        <div class="col-md-3 col-sm-6">
            <div class="kpi-tile" style="background: #0ea5e9;">
                <div class="kpi-icon-circle">
                    <i class="ri-exchange-dollar-line"></i>
                </div>
                <div class="kpi-label mb-1">
                    {{ __('gym_trans.kpi_net_cash') ?? 'صافي النقدية' }}
                </div>
                <div class="kpi-value">
                    {{ number_format($net_cash, 2) }}
                </div>
            </div>
        </div>

        {{-- إجمالي الأعضاء --}}
        <div class="col-md-3 col-sm-6">
            <div class="kpi-tile" style="background: #6366f1;">
                <div class="kpi-icon-circle">
                    <i class="ri-team-line"></i>
                </div>
                <div class="kpi-label mb-1">
                    {{ __('gym_trans.kpi_members_count') ?? 'إجمالي الأعضاء' }}
                </div>
                <div class="kpi-value">
                    {{ number_format($members_count) }}
                </div>
            </div>
        </div>
    </div>

    {{-- زر/شريط بنفس فكرة "سجل الأعضاء" --}}
    <div class="mb-3">
        <button type="button" class="btn w-100 text-white fw-semibold shadow-sm py-3"
            style="background: #6366f1; border-radius: 1.1rem;">
            <i class="ri-bar-chart-2-line me-1"></i>
            {{ __('gym_trans.reports_center_title') ?? 'مركز التقارير العامة' }}
        </button>
    </div>

    {{-- كروت KPI إضافية (أعضاء جدد، حضور، اشتراكات، حصص) --}}
    <div class="row g-3 mb-3">
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body text-center py-3">
                    <div class="small text-muted mb-1">
                        {{ __('gym_trans.kpi_new_members') ?? 'أعضاء جدد في الفترة' }}
                    </div>
                    <div class="fw-bold fs-5">{{ number_format($new_members_count) }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body text-center py-3">
                    <div class="small text-muted mb-1">
                        {{ __('gym_trans.kpi_checkins') ?? 'عدد الزيارات (الحضور)' }}
                    </div>
                    <div class="fw-bold fs-5">{{ number_format($checkins_count) }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body text-center py-3">
                    <div class="small text-muted mb-1">
                        {{ __('gym_trans.kpi_subscriptions') ?? 'الاشتراكات' }}
                    </div>
                    <div class="fw-bold fs-5">{{ number_format($subscriptions_cnt) }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body text-center py-3">
                    <div class="small text-muted mb-1">
                        {{ __('gym_trans.kpi_classes') ?? 'عدد الحصص المعرفة' }}
                    </div>
                    <div class="fw-bold fs-5">{{ number_format($classes_cnt) }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- فلاتر الفترة (تحت الشريط البنفسجي مثل بار الفلاتر في الأعضاء) --}}
    <div class="card border-0 shadow-sm rounded-4 mb-3">
        <div class="card-body">
            <div class="row g-2 align-items-end">

                {{-- من تاريخ --}}
                <div class="col-md-3 col-sm-6">
                    <label class="form-label fw-semibold">
                        {{ __('gym_trans.date_from') }}
                    </label>
                    <input type="date" class="form-control" wire:model="date_from">
                </div>

                {{-- إلى تاريخ --}}
                <div class="col-md-3 col-sm-6">
                    <label class="form-label fw-semibold">
                        {{ __('gym_trans.date_to') }}
                    </label>
                    <input type="date" class="form-control" wire:model="date_to">
                </div>

                {{-- أزرار الفترة السريعة --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold d-block">
                        {{ __('gym_trans.quick_period') ?? 'اختيار فترة سريعة' }}
                    </label>
                    <div class="btn-group w-100 btn-group-sm">
                        <button type="button"
                            class="btn btn-outline-secondary {{ $period === 'today' ? 'active' : '' }}"
                            wire:click="setPeriod('today')">
                            {{ __('gym_trans.period_today') ?? 'اليوم' }}
                        </button>
                        <button type="button"
                            class="btn btn-outline-secondary {{ $period === 'week' ? 'active' : '' }}"
                            wire:click="setPeriod('week')">
                            {{ __('gym_trans.period_week') ?? 'هذا الأسبوع' }}
                        </button>
                        <button type="button"
                            class="btn btn-outline-secondary {{ $period === 'month' ? 'active' : '' }}"
                            wire:click="setPeriod('month')">
                            {{ __('gym_trans.period_month') ?? 'هذا الشهر' }}
                        </button>
                        <button type="button"
                            class="btn btn-outline-secondary {{ $period === 'custom' ? 'active' : '' }}"
                            wire:click="setPeriod('custom')">
                            {{ __('gym_trans.period_custom') ?? 'مخصص' }}
                        </button>
                    </div>
                    <div class="form-text mt-1">
                        {{ __('gym_trans.reports_period_hint') ?? 'كل الأرقام والجداول بالأسفل تعتمد على الفترة المختارة.' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- الجداول (كل جدول في كارد كامل العرض زي جدول الأعضاء) --}}

    {{-- جدول المدفوعات --}}
    <div class="card border-0 shadow-sm rounded-4 mb-3 text-secondary">
        <div class="card-header card-soft-header d-flex justify-content-between align-items-center">
            <span class="fw-semibold">
                <i class="ri-money-dollar-circle-line me-1"></i>
                {{ __('gym_trans.latest_payments') ?? 'أحدث المدفوعات' }}
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('gym_trans.member') }}</th>
                            <th>{{ __('gym_trans.amount') }}</th>
                            <th>{{ __('gym_trans.date') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($payments as $p)
                            <tr>
                                <td>{{ $p->member?->first_name . ' ' . $p->member?->last_name }}</td>
                                <td>{{ number_format($p->amount, 2) }}</td>
                                <td>{{ optional($p->date)->format('Y-m-d') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">
                                    {{ __('gym_trans.no_payments_found') ?? 'لا توجد مدفوعات في هذه الفترة' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- جدول المصروفات --}}
    <div class="card border-0 shadow-sm rounded-4 mb-3 text-secondary">
        <div class="card-header card-soft-header d-flex justify-content-between align-items-center">
            <span class="fw-semibold">
                <i class="ri-wallet-3-line me-1"></i>
                {{ __('gym_trans.latest_expenses') ?? 'أحدث المصروفات' }}
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('gym_trans.expense_date') }}</th>
                            <th>{{ __('gym_trans.expense_title') }}</th>
                            <th>{{ __('gym_trans.amount') }}</th>
                            {{-- 👈 وصف المصروف --}}
                            <th>{{ __('gym_trans.expense_notes') ?? 'وصف المصروف' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($expenses as $e)
                            <tr>
                                <td>{{ optional($e->expense_date)->format('Y-m-d') }}</td>
                                <td>{{ $e->title }}</td>
                                <td>{{ number_format($e->amount, 2) }}</td>
                                {{-- 👈 عرض الوصف (notes) --}}
                                <td>{{ $e->notes }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">
                                    {{ __('gym_trans.no_expenses_found') ?? 'لا توجد مصروفات في هذه الفترة' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    {{-- جدول الحضور --}}
    <div class="card border-0 shadow-sm rounded-4 mb-3 text-secondary">
        <div class="card-header card-soft-header d-flex justify-content-between align-items-center">
            <span class="fw-semibold">
                <i class="ri-user-follow-line me-1"></i>
                {{ __('gym_trans.latest_attendance') ?? 'أحدث الحضور' }}
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('gym_trans.member') }}</th>
                            <th>{{ __('gym_trans.checkin_at') }}</th>
                            <th>{{ __('gym_trans.source') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($attendances as $a)
                            <tr>
                                <td>{{ $a->member?->first_name . ' ' . $a->member?->last_name }}</td>
                                <td>{{ optional($a->checkin_at)->format('Y-m-d H:i') }}</td>
                                <td>{{ $a->source }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">
                                    {{ __('gym_trans.no_attendance_found') ?? 'لا توجد سجلات حضور في هذه الفترة' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
