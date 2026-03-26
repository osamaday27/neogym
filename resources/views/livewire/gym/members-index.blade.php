<div dir="rtl">

    {{-- ✅ تنبيهات عامة --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-pill px-4">
            <i class="ri-check-double-line me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm rounded-pill px-4">
            <i class="ri-error-warning-line me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 🧭 شريط العنوان والخبز --}}
    <div class="row mb-3">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 text-dark">
                    <i class="ri-fitness-line align-middle me-1"></i> {{ __('gym_trans.title') }}
                </h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}"
                                class="text-muted">{{ __('gym_trans.home') }}</a></li>
                        <li class="breadcrumb-item active text-dark">{{ __('gym_trans.dashboard') }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    {{-- 🔘 أزرار سريعة أعلى الصفحة --}}
    <div class="row g-2 mb-3">
        <div class="col-12 d-flex flex-wrap gap-2">
            <button class="btn btn-primary rounded-pill" wire:click="openModal('member')">
                <i class="ri-user-add-line me-1"></i> {{ __('gym_trans.add_member') }}
            </button>
            <button class="btn btn-success rounded-pill" wire:click="openModal('subscription')">
                <i class="ri-vip-crown-line me-1"></i> {{ __('gym_trans.add_subscription') }}
            </button>
            <button class="btn btn-info rounded-pill" wire:click="openModal('class')">
                <i class="ri-calendar-event-line me-1"></i> {{ __('gym_trans.schedule_class') }}
            </button>
            <button class="btn btn-warning rounded-pill" wire:click="openModal('payment')">
                <i class="ri-bank-card-line me-1"></i> {{ __('gym_trans.record_payment') }}
            </button>
        </div>
    </div>

    {{-- 📊 كروت إحصائية سريعة --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted">{{ __('gym_trans.active_members') }}</div>
                            <h4 class="mb-0">{{ $stats['active_members'] ?? 0 }}</h4>
                        </div>
                        <i class="ri-user-smile-line fs-1 text-primary"></i>
                    </div>
                    <small class="text-muted">{{ __('gym_trans.members_with_valid_subs') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted">{{ __('gym_trans.today_checkins') }}</div>
                            <h4 class="mb-0">{{ $stats['today_checkins'] ?? 0 }}</h4>
                        </div>
                        <i class="ri-door-open-line fs-1 text-success"></i>
                    </div>
                    <small class="text-muted">{{ __('gym_trans.checkins_today_hint') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted">{{ __('gym_trans.month_revenue') }}</div>
                            <h4 class="mb-0">{{ number_format($stats['month_revenue'] ?? 0, 2) }}</h4>
                        </div>
                        <i class="ri-cash-line fs-1 text-warning"></i>
                    </div>
                    <small class="text-muted">{{ __('gym_trans.revenue_current_month') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-muted">{{ __('gym_trans.classes_today') }}</div>
                            <h4 class="mb-0">{{ $stats['classes_today'] ?? 0 }}</h4>
                        </div>
                        <i class="ri-timer-flash-line fs-1 text-info"></i>
                    </div>
                    <small class="text-muted">{{ __('gym_trans.classes_scheduled_today') }}</small>
                </div>
            </div>
        </div>
    </div>

    {{-- 🔹 Tabs --}}
    <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $activeTab === 'overview' ? 'active' : '' }}"
                wire:click="$set('activeTab','overview')" type="button" role="tab">
                <i class="ri-dashboard-line"></i> {{ __('gym_trans.overview_tab') }}
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $activeTab === 'members' ? 'active' : '' }}" wire:click="$set('activeTab','members')"
                type="button" role="tab">
                <i class="ri-team-line"></i> {{ __('gym_trans.members_tab') }}
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $activeTab === 'subscriptions' ? 'active' : '' }}"
                wire:click="$set('activeTab','subscriptions')" type="button" role="tab">
                <i class="ri-vip-line"></i> {{ __('gym_trans.subscriptions_tab') }}
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $activeTab === 'classes' ? 'active' : '' }}" wire:click="$set('activeTab','classes')"
                type="button" role="tab">
                <i class="ri-calendar-check-line"></i> {{ __('gym_trans.classes_tab') }}
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $activeTab === 'trainers' ? 'active' : '' }}"
                wire:click="$set('activeTab','trainers')" type="button" role="tab">
                <i class="ri-user-star-line"></i> {{ __('gym_trans.trainers_tab') }}
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $activeTab === 'attendance' ? 'active' : '' }}"
                wire:click="$set('activeTab','attendance')" type="button" role="tab">
                <i class="ri-door-open-line"></i> {{ __('gym_trans.attendance_tab') }}
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $activeTab === 'payments' ? 'active' : '' }}"
                wire:click="$set('activeTab','payments')" type="button" role="tab">
                <i class="ri-bank-card-line"></i> {{ __('gym_trans.payments_tab') }}
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $activeTab === 'reports' ? 'active' : '' }}"
                wire:click="$set('activeTab','reports')" type="button" role="tab">
                <i class="ri-bar-chart-2-line"></i> {{ __('gym_trans.reports_tab') }}
            </button>
        </li>
    </ul>

    <div class="tab-content">

        {{-- 🧩 تبويب: نظرة عامة --}}
        @if ($activeTab === 'overview')
            <div class="card shadow-sm border-0 rounded-4 mb-3">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">{{ __('gym_trans.quick_checkin') }}</label>
                            <div class="input-group">
                                <input type="text" class="form-control"
                                    placeholder="{{ __('gym_trans.search_member_phone_or_code') }}"
                                    wire:model.defer="quickCheckinQuery" wire:keydown.enter="quickCheckin">
                                <button class="btn btn-primary" wire:click="quickCheckin">
                                    <i class="ri-login-circle-line"></i> {{ __('gym_trans.checkin') }}
                                </button>
                            </div>
                            <small class="text-muted">{{ __('gym_trans.checkin_hint') }}</small>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">{{ __('gym_trans.activity_stream') }}</label>
                            <div class="border rounded p-3" style="max-height:220px;overflow:auto">
                                @forelse($activity ?? [] as $row)
                                    <div class="d-flex align-items-center justify-content-between py-1">
                                        <div>
                                            <strong>{{ $row['title'] }}</strong>
                                            <div class="text-muted small">{{ $row['detail'] }}</div>
                                        </div>
                                        <span class="badge bg-light text-dark">{{ $row['time'] }}</span>
                                    </div>
                                    <hr class="my-2">
                                @empty
                                    <div class="text-muted">{{ __('gym_trans.no_activity') }}</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- 👥 تبويب: الأعضاء --}}
        @if ($activeTab === 'members')
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-light d-flex align-items-center justify-content-between">
                    <h5 class="mb-0"><i class="ri-team-line me-1"></i> {{ __('gym_trans.members_list') }}</h5>
                    <div class="d-flex gap-2">
                        <input type="text" class="form-control form-control-sm"
                            placeholder="{{ __('gym_trans.search_members_placeholder') }}"
                            wire:model.debounce.500ms="memberSearch">
                        <select class="form-select form-select-sm" wire:model="memberStatusFilter"
                            style="min-width:160px">
                            <option value="">{{ __('gym_trans.all_status') }}</option>
                            <option value="active">{{ __('gym_trans.status_active') }}</option>
                            <option value="expired">{{ __('gym_trans.status_expired') }}</option>
                            <option value="frozen">{{ __('gym_trans.status_frozen') }}</option>
                        </select>
                        <button class="btn btn-primary btn-sm rounded-pill" wire:click="openModal('member')">
                            <i class="ri-user-add-line"></i> {{ __('gym_trans.add_member') }}
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('gym_trans.member_name') }}</th>
                                    <th>{{ __('gym_trans.phone') }}</th>
                                    <th>{{ __('gym_trans.plan') }}</th>
                                    <th>{{ __('gym_trans.expiry_date') }}</th>
                                    <th>{{ __('gym_trans.status') }}</th>
                                    <th class="text-center">{{ __('gym_trans.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($members ?? [] as $idx => $m)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td>{{ $m->first_name }} {{ $m->last_name }}</td>
                                        <td>{{ $m->phone }}</td>
                                        <td>{{ optional($m->activeSubscription)->plan->name ?? __('gym_trans.no_subscription') }}
                                        </td>
                                        <td>{{ optional($m->activeSubscription)->expiry_date ?? __('gym_trans.not_available') }}
                                        </td>
                                        <td>
                                            @if ($m->status === 'active')
                                                <span
                                                    class="badge bg-success">{{ __('gym_trans.status_active') }}</span>
                                            @elseif($m->status === 'expired')
                                                <span
                                                    class="badge bg-danger">{{ __('gym_trans.status_expired') }}</span>
                                            @elseif($m->status === 'frozen')
                                                <span
                                                    class="badge bg-warning">{{ __('gym_trans.status_frozen') }}</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $m->status }}</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <button class="btn btn-sm btn-outline-primary"
                                                    wire:click="editMember({{ $m->id }})">
                                                    <i class="ri-edit-2-line"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-info"
                                                    wire:click="openMemberProfile({{ $m->id }})">
                                                    <i class="ri-id-card-line"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-success"
                                                    wire:click="renew({{ $m->id }})">
                                                    <i class="ri-refresh-line"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger"
                                                    wire:click="confirmDelete('member',{{ $m->id }})">
                                                    <i class="ri-delete-bin-6-line"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            {{ __('gym_trans.no_members_found') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- 📄 ترقيم --}}
                    <div class="mt-3">
                        {{ $members?->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        @endif

        {{-- 🎟️ تبويب: الاشتراكات --}}
        @if ($activeTab === 'subscriptions')
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-light d-flex align-items-center justify-content-between">
                    <h5 class="mb-0"><i class="ri-vip-line me-1"></i> {{ __('gym_trans.subscriptions_list') }}</h5>
                    <div class="d-flex gap-2">
                        <input type="text" class="form-control form-control-sm"
                            placeholder="{{ __('gym_trans.search_plans_placeholder') }}"
                            wire:model.debounce.500ms="planSearch">
                        <button class="btn btn-success btn-sm rounded-pill" wire:click="openModal('subscription')">
                            <i class="ri-add-circle-line"></i> {{ __('gym_trans.add_subscription') }}
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row g-3">
                        @forelse($plans ?? [] as $plan)
                            <div class="col-md-4">
                                <div class="card border-0 shadow-sm rounded-4 h-100">
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="mb-1">{{ $plan->name }}</h5>
                                        <div class="text-muted small mb-2">{{ $plan->duration_days }}
                                            {{ __('gym_trans.days') }}</div>
                                        <h4 class="mb-3">{{ number_format($plan->price, 2) }}</h4>
                                        <ul class="mb-3">
                                            <li>{{ __('gym_trans.sessions_per_week') }}:
                                                {{ $plan->sessions_per_week }}</li>
                                            <li>{{ __('gym_trans.features') }}: {{ $plan->features }}</li>
                                        </ul>
                                        <div class="mt-auto d-flex gap-2">
                                            <button class="btn btn-sm btn-outline-primary"
                                                wire:click="editPlan({{ $plan->id }})">
                                                <i class="ri-edit-2-line"></i> {{ __('gym_trans.edit') }}
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger"
                                                wire:click="confirmDelete('plan',{{ $plan->id }})">
                                                <i class="ri-delete-bin-line"></i> {{ __('gym_trans.delete') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center text-muted">{{ __('gym_trans.no_plans_found') }}</div>
                        @endforelse
                    </div>

                    <div class="mt-3">
                        {{ $plans?->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        @endif

        {{-- 🗓️ تبويب: الحصص --}}
        @if ($activeTab === 'classes')
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-light d-flex align-items-center justify-content-between">
                    <h5 class="mb-0"><i class="ri-calendar-check-line me-1"></i>
                        {{ __('gym_trans.classes_schedule') }}</h5>
                    <div class="d-flex gap-2">
                        <input type="date" class="form-control form-control-sm" wire:model="classDate">
                        <select class="form-select form-select-sm" wire:model="classTrainerId"
                            style="min-width:180px">
                            <option value="">{{ __('gym_trans.all_trainers') }}</option>
                            @foreach ($trainersList ?? [] as $t)
                                <option value="{{ $t->id }}">{{ $t->name }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-info btn-sm rounded-pill" wire:click="openModal('class')">
                            <i class="ri-add-circle-line"></i> {{ __('gym_trans.schedule_class') }}
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>{{ __('gym_trans.class_name') }}</th>
                                    <th>{{ __('gym_trans.trainer') }}</th>
                                    <th>{{ __('gym_trans.room') }}</th>
                                    <th>{{ __('gym_trans.capacity') }}</th>
                                    <th>{{ __('gym_trans.start_time') }}</th>
                                    <th>{{ __('gym_trans.end_time') }}</th>
                                    <th class="text-center">{{ __('gym_trans.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($classes ?? [] as $c)
                                    <tr>
                                        <td>{{ $c->name }}</td>
                                        <td>{{ $c->trainer_name }}</td>
                                        <td>{{ $c->room_name }}</td>
                                        <td>{{ $c->capacity }}</td>
                                        <td>{{ $c->start_time }}</td>
                                        <td>{{ $c->end_time }}</td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <button class="btn btn-sm btn-outline-primary"
                                                    wire:click="editClass({{ $c->id }})">
                                                    <i class="ri-edit-2-line"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-success"
                                                    wire:click="openEnrollModal({{ $c->id }})">
                                                    <i class="ri-user-received-2-line"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger"
                                                    wire:click="confirmDelete('class',{{ $c->id }})">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            {{ __('gym_trans.no_classes_found') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $classes?->links('pagination::bootstrap-5') }}</div>
                </div>
            </div>
        @endif

        {{-- 🧑‍🏫 تبويب: المدربون --}}
        @if ($activeTab === 'trainers')
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-light d-flex align-items-center justify-content-between">
                    <h5 class="mb-0"><i class="ri-user-star-line me-1"></i> {{ __('gym_trans.trainers_list') }}
                    </h5>
                    <div class="d-flex gap-2">
                        <input type="text" class="form-control form-control-sm"
                            placeholder="{{ __('gym_trans.search_trainers_placeholder') }}"
                            wire:model.debounce.500ms="trainerSearch">
                        <button class="btn btn-primary btn-sm rounded-pill" wire:click="openModal('trainer')">
                            <i class="ri-user-add-line"></i> {{ __('gym_trans.add_trainer') }}
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row g-3">
                        @forelse($trainers ?? [] as $tr)
                            <div class="col-md-4">
                                <div class="card border-0 shadow-sm rounded-4 h-100">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <h5 class="mb-0">{{ $tr->name }}</h5>
                                            <span class="badge bg-light text-dark">{{ $tr->specialty }}</span>
                                        </div>
                                        <div class="text-muted small mt-1">{{ $tr->phone }}</div>
                                        <div class="mt-3 text-muted">{{ $tr->bio }}</div>
                                        <div class="mt-auto d-flex gap-2">
                                            <button class="btn btn-sm btn-outline-primary"
                                                wire:click="editTrainer({{ $tr->id }})">
                                                <i class="ri-edit-2-line"></i> {{ __('gym_trans.edit') }}
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger"
                                                wire:click="confirmDelete('trainer',{{ $tr->id }})">
                                                <i class="ri-delete-bin-line"></i> {{ __('gym_trans.delete') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center text-muted">{{ __('gym_trans.no_trainers_found') }}</div>
                        @endforelse
                    </div>
                    <div class="mt-3">{{ $trainers?->links('pagination::bootstrap-5') }}</div>
                </div>
            </div>
        @endif

        {{-- ✅ تبويب: الحضور --}}
        @if ($activeTab === 'attendance')
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-light d-flex align-items-center justify-content-between">
                    <h5 class="mb-0"><i class="ri-door-open-line me-1"></i> {{ __('gym_trans.attendance_today') }}
                    </h5>
                    <div class="d-flex gap-2">
                        <input type="date" class="form-control form-control-sm" wire:model="attendanceDate">
                        <input type="text" class="form-control form-control-sm"
                            placeholder="{{ __('gym_trans.search_member_phone_or_code') }}"
                            wire:model.debounce.500ms="attendanceSearch">
                        <button class="btn btn-primary btn-sm rounded-pill" wire:click="exportAttendance">
                            <i class="ri-file-excel-2-line"></i> {{ __('gym_trans.export') }}
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('gym_trans.member_name') }}</th>
                                    <th>{{ __('gym_trans.phone') }}</th>
                                    <th>{{ __('gym_trans.checkin_time') }}</th>
                                    <th>{{ __('gym_trans.source') }}</th>
                                    <th class="text-center">{{ __('gym_trans.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($attendance ?? [] as $idx => $a)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td>{{ $a->member_name }}</td>
                                        <td>{{ $a->phone }}</td>
                                        <td>{{ $a->checkin_at }}</td>
                                        <td><span
                                                class="badge bg-light text-dark">{{ $a->source ?? 'manual' }}</span>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-outline-danger"
                                                wire:click="confirmDelete('attendance',{{ $a->id }})">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">
                                            {{ __('gym_trans.no_attendance_found') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $attendance?->links('pagination::bootstrap-5') }}</div>
                </div>
            </div>
        @endif

        {{-- 💳 تبويب: المدفوعات --}}
        @if ($activeTab === 'payments')
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-light d-flex align-items-center justify-content-between">
                    <h5 class="mb-0"><i class="ri-bank-card-line me-1"></i> {{ __('gym_trans.payments_list') }}
                    </h5>
                    <div class="d-flex gap-2">
                        <input type="date" class="form-control form-control-sm" wire:model="paymentDateFrom">
                        <input type="date" class="form-control form-control-sm" wire:model="paymentDateTo">
                        <select class="form-select form-select-sm" wire:model="paymentMethod"
                            style="min-width:160px">
                            <option value="">{{ __('gym_trans.all_methods') }}</option>
                            <option value="cash">{{ __('gym_trans.cash') }}</option>
                            <option value="card">{{ __('gym_trans.card') }}</option>
                            <option value="bank">{{ __('gym_trans.bank') }}</option>
                        </select>
                        <button class="btn btn-warning btn-sm rounded-pill" wire:click="openModal('payment')">
                            <i class="ri-add-circle-line"></i> {{ __('gym_trans.record_payment') }}
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('gym_trans.date') }}</th>
                                    <th>{{ __('gym_trans.member_name') }}</th>
                                    <th>{{ __('gym_trans.subscription') }}</th>
                                    <th>{{ __('gym_trans.amount') }}</th>
                                    <th>{{ __('gym_trans.method') }}</th>
                                    <th class="text-center">{{ __('gym_trans.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($payments ?? [] as $idx => $p)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td>{{ $p->date }}</td>
                                        <td>{{ $p->member_name }}</td>
                                        <td>{{ $p->plan_name }}</td>
                                        <td>{{ number_format($p->amount, 2) }}</td>
                                        <td><span
                                                class="badge bg-light text-dark text-uppercase">{{ $p->method }}</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <button class="btn btn-sm btn-outline-primary"
                                                    wire:click="printReceipt({{ $p->id }})">
                                                    <i class="ri-printer-line"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger"
                                                    wire:click="confirmDelete('payment',{{ $p->id }})">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            {{ __('gym_trans.no_payments_found') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $payments?->links('pagination::bootstrap-5') }}</div>
                </div>
            </div>
        @endif

        {{-- 📈 تبويب: التقارير --}}
        @if ($activeTab === 'reports')
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-light d-flex align-items-center justify-content-between">
                    <h5 class="mb-0"><i class="ri-bar-chart-2-line me-1"></i> {{ __('gym_trans.reports_center') }}
                    </h5>
                    <div class="d-flex gap-2">
                        <select class="form-select form-select-sm" wire:model="reportType" style="min-width:220px">
                            <option value="revenue">{{ __('gym_trans.report_revenue') }}</option>
                            <option value="attendance">{{ __('gym_trans.report_attendance') }}</option>
                            <option value="members">{{ __('gym_trans.report_members_growth') }}</option>
                            <option value="classes">{{ __('gym_trans.report_classes_utilization') }}</option>
                        </select>
                        <input type="date" class="form-control form-control-sm" wire:model="reportFrom">
                        <input type="date" class="form-control form-control-sm" wire:model="reportTo">
                        <button class="btn btn-primary btn-sm rounded-pill" wire:click="generateReport">
                            <i class="ri-bar-chart-box-line"></i> {{ __('gym_trans.generate') }}
                        </button>
                        <button class="btn btn-outline-secondary btn-sm rounded-pill" wire:click="exportReport">
                            <i class="ri-download-2-line"></i> {{ __('gym_trans.export') }}
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    {{-- Placeholder للرسوم البيانية أو الجداول الناتجة --}}
                    @if (!empty($reportHtml))
                        {!! $reportHtml !!}
                    @else
                        <div class="text-muted">{{ __('gym_trans.no_report_yet') }}</div>
                    @endif
                </div>
            </div>
        @endif
    </div>

    {{-- ========================= Modals ========================= --}}

    {{-- ➕ عضو جديد / تعديل --}}
    <div class="modal fade @if ($modal === 'member') show d-block @endif" tabindex="-1"
        style="@if ($modal === 'member') display:block; background:rgba(0,0,0,.5) @endif">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="ri-user-add-line me-1"></i>
                        {{ $editId ? __('gym_trans.edit_member') : __('gym_trans.add_member') }}
                    </h5>
                    <button type="button" class="btn-close" wire:click="closeModal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('gym_trans.member_name') }}</label>
                            <input type="text" class="form-control" wire:model.defer="form.member.name">
                            @error('form.member.name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">{{ __('gym_trans.phone') }}</label>
                            <input type="text" class="form-control" wire:model.defer="form.member.phone">
                            @error('form.member.phone')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">{{ __('gym_trans.gender') }}</label>
                            <select class="form-select" wire:model.defer="form.member.gender">
                                <option value="male">{{ __('gym_trans.male') }}</option>
                                <option value="female">{{ __('gym_trans.female') }}</option>
                            </select>
                            @error('form.member.gender')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('gym_trans.start_date') }}</label>
                            <input type="date" class="form-control" wire:model.defer="form.member.start_date">
                            @error('form.member.start_date')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('gym_trans.plan') }}</label>
                            <select class="form-select" wire:model.defer="form.member.plan_id">
                                <option value="">{{ __('gym_trans.choose') }}</option>
                                @foreach ($plansAll ?? [] as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                @endforeach
                            </select>
                            @error('form.member.plan_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('gym_trans.notes') }}</label>
                            <input type="text" class="form-control" wire:model.defer="form.member.notes">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary rounded-pill"
                        wire:click="closeModal">{{ __('gym_trans.cancel') }}</button>
                    <button class="btn btn-primary rounded-pill" wire:click="saveMember">
                        <i class="ri-save-3-line"></i> {{ __('gym_trans.save') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ➕ اشتراك جديد / تعديل --}}
    <div class="modal fade @if ($modal === 'subscription') show d-block @endif" tabindex="-1"
        style="@if ($modal === 'subscription') display:block; background:rgba(0,0,0,.5) @endif">
        <div class="modal-dialog">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="ri-vip-crown-line me-1"></i>
                        {{ $editId ? __('gym_trans.edit_subscription') : __('gym_trans.add_subscription') }}
                    </h5>
                    <button type="button" class="btn-close" wire:click="closeModal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label">{{ __('gym_trans.subscription_name') }}</label>
                            <input type="text" class="form-control" wire:model.defer="form.plan.name">
                            @error('form.plan.name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">{{ __('gym_trans.price') }}</label>
                            <input type="number" step="0.01" class="form-control"
                                wire:model.defer="form.plan.price">
                            @error('form.plan.price')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('gym_trans.duration_days') }}</label>
                            <input type="number" class="form-control" wire:model.defer="form.plan.duration_days">
                            @error('form.plan.duration_days')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('gym_trans.sessions_per_week') }}</label>
                            <input type="number" class="form-control"
                                wire:model.defer="form.plan.sessions_per_week">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('gym_trans.status') }}</label>
                            <select class="form-select" wire:model.defer="form.plan.status">
                                <option value="active">{{ __('gym_trans.status_active') }}</option>
                                <option value="inactive">{{ __('gym_trans.status_inactive') }}</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('gym_trans.features') }}</label>
                            <textarea class="form-control" rows="3" wire:model.defer="form.plan.features"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary rounded-pill"
                        wire:click="closeModal">{{ __('gym_trans.cancel') }}</button>
                    <button class="btn btn-success rounded-pill" wire:click="savePlan">
                        <i class="ri-save-3-line"></i> {{ __('gym_trans.save') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- 🗓️ جدول حصة --}}
    <div class="modal fade @if ($modal === 'class') show d-block @endif" tabindex="-1"
        style="@if ($modal === 'class') display:block; background:rgba(0,0,0,.5) @endif">
        <div class="modal-dialog">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="ri-calendar-event-line me-1"></i>
                        {{ $editId ? __('gym_trans.edit_class') : __('gym_trans.schedule_class') }}
                    </h5>
                    <button type="button" class="btn-close" wire:click="closeModal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('gym_trans.class_name') }}</label>
                            <input type="text" class="form-control" wire:model.defer="form.class.name">
                            @error('form.class.name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('gym_trans.trainer') }}</label>
                            <select class="form-select" wire:model.defer="form.class.trainer_id">
                                <option value="">{{ __('gym_trans.choose') }}</option>
                                @foreach ($trainersList ?? [] as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                                @endforeach
                            </select>
                            @error('form.class.trainer_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('gym_trans.room') }}</label>
                            <input type="text" class="form-control" wire:model.defer="form.class.room">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">{{ __('gym_trans.capacity') }}</label>
                            <input type="number" class="form-control" wire:model.defer="form.class.capacity">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">{{ __('gym_trans.day') }}</label>
                            <select class="form-select" wire:model.defer="form.class.weekday">
                                @foreach (['saturday', 'sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday'] as $d)
                                    <option value="{{ $d }}">{{ __('gym_trans.day_' . $d) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('gym_trans.start_time') }}</label>
                            <input type="time" class="form-control" wire:model.defer="form.class.start_time">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('gym_trans.end_time') }}</label>
                            <input type="time" class="form-control" wire:model.defer="form.class.end_time">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary rounded-pill"
                        wire:click="closeModal">{{ __('gym_trans.cancel') }}</button>
                    <button class="btn btn-info rounded-pill" wire:click="saveClass">
                        <i class="ri-save-3-line"></i> {{ __('gym_trans.save') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- 💳 تسجيل دفعة --}}
    <div class="modal fade @if ($modal === 'payment') show d-block @endif" tabindex="-1"
        style="@if ($modal === 'payment') display:block; background:rgba(0,0,0,.5) @endif">
        <div class="modal-dialog">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="ri-bank-card-line me-1"></i> {{ __('gym_trans.record_payment') }}
                    </h5>
                    <button type="button" class="btn-close" wire:click="closeModal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label">{{ __('gym_trans.member') }}</label>
                            <input type="text" class="form-control"
                                placeholder="{{ __('gym_trans.search_member_phone_or_code') }}"
                                wire:model.debounce.500ms="paymentMemberQuery">
                            @if (!empty($paymentMemberResults))
                                <div class="border rounded mt-1" style="max-height:180px;overflow:auto">
                                    @foreach ($paymentMemberResults as $opt)
                                        <div class="p-2 hover-bg" style="cursor:pointer"
                                            wire:click="choosePaymentMember({{ $opt['id'] }})">
                                            <strong>{{ $opt['name'] }}</strong> — <span
                                                class="text-muted">{{ $opt['phone'] }}</span>
                                        </div>
                                        <hr class="my-1">
                                    @endforeach
                                </div>
                            @endif
                            @error('form.payment.member_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">{{ __('gym_trans.amount') }}</label>
                            <input type="number" step="0.01" class="form-control"
                                wire:model.defer="form.payment.amount">
                            @error('form.payment.amount')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('gym_trans.method') }}</label>
                            <select class="form-select" wire:model.defer="form.payment.method">
                                <option value="cash">{{ __('gym_trans.cash') }}</option>
                                <option value="card">{{ __('gym_trans.card') }}</option>
                                <option value="bank">{{ __('gym_trans.bank') }}</option>
                            </select>
                            @error('form.payment.method')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('gym_trans.date') }}</label>
                            <input type="date" class="form-control" wire:model.defer="form.payment.date">
                            @error('form.payment.date')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('gym_trans.notes') }}</label>
                            <input type="text" class="form-control" wire:model.defer="form.payment.notes">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary rounded-pill"
                        wire:click="closeModal">{{ __('gym_trans.cancel') }}</button>
                    <button class="btn btn-warning rounded-pill" wire:click="savePayment">
                        <i class="ri-save-3-line"></i> {{ __('gym_trans.save') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- 🧾 تأكيد الحذف --}}
    <div class="modal fade @if ($confirmingDelete) show d-block @endif" tabindex="-1"
        style="@if ($confirmingDelete) display:block; background:rgba(0,0,0,.5) @endif">
        <div class="modal-dialog">
            <div class="modal-content rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">
                        <i class="ri-error-warning-line me-1"></i> {{ __('gym_trans.confirm_delete') }}
                    </h5>
                    <button type="button" class="btn-close" wire:click="$set('confirmingDelete', false)"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">{{ __('gym_trans.confirm_delete_msg') }}</p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary rounded-pill"
                        wire:click="$set('confirmingDelete', false)">{{ __('gym_trans.cancel') }}</button>
                    <button class="btn btn-danger rounded-pill" wire:click="deleteConfirmed">
                        <i class="ri-delete-bin-6-line"></i> {{ __('gym_trans.delete') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- طبقة خلفية للمودالات --}}
    @if (in_array($modal, ['member', 'subscription', 'class', 'payment']) || $confirmingDelete)
        <div class="modal-backdrop fade show"></div>
    @endif

    {{-- ✨ تحسين صغير للـ hover --}}
    <style>
        .hover-bg:hover {
            background: #f7f7f7;
        }
    </style>
</div>
