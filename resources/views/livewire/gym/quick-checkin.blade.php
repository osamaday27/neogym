<div class="py-3" dir="rtl">

    {{-- 🧍‍♂️ بطاقة العضو - في الأعلى --}}
    @if ($member)
        <div
            class="member-card-top member-card-{{ $member['subscription_status'] ?? 'active' }} animate__animated animate__fadeInDown animate__faster mb-4">
            <div class="member-card-content">
                <div class="member-photo">
                    @if (!empty($member['photo']))
                        <img src="{{ asset($member['photo']) }}" alt="member">
                    @else
                        <img src="{{ asset('assets/images/default-avatar.png') }}" alt="member">
                    @endif
                    <span class="status-indicator status-{{ $member['status'] ?? 'active' }}"></span>
                </div>

                <div class="member-main-info">
                    <h3 class="member-display-name">{{ $member['name'] ?? __('غير محدد') }}</h3>
                    <p class="member-display-code">{{ $member['code'] ?? 'N/A' }}</p>

                    {{-- تنبيه حالة الاشتراك --}}
                    @if (isset($member['subscription_status']) && $member['subscription_status'] === 'expired')
                        @if (isset($member['days_left']) && $member['days_left'] < 0)
                            <span class="subscription-alert alert-danger">
                                <i class="ri-error-warning-line"></i>
                                {{ __('الاشتراك منتهي منذ') }} {{ abs($member['days_left']) }} {{ __('يوم') }}
                            </span>
                        @else
                            <span class="subscription-alert alert-danger">
                                <i class="ri-alarm-warning-line"></i>
                                {{ __('ينتهي خلال') }} {{ $member['days_left'] ?? 0 }} {{ __('أيام!') }}
                            </span>
                        @endif
                    @elseif(isset($member['subscription_status']) && $member['subscription_status'] === 'warning')
                        <span class="subscription-alert alert-warning">
                            <i class="ri-time-line"></i>
                            {{ __('ينتهي خلال') }} {{ $member['days_left'] ?? 0 }} {{ __('أيام') }}
                        </span>
                    @endif
                </div>

                <div class="member-details-grid">
                    <div class="detail-item">
                        <i class="ri-vip-crown-line"></i>
                        <div>
                            <small>{{ __('الخطة') }}</small>
                            <strong>{{ $member['plan'] ?? __('غير محدد') }}</strong>
                        </div>
                    </div>

                    <div class="detail-item">
                        <i class="ri-user-star-line"></i>
                        <div>
                            <small>{{ __('المدرب') }}</small>
                            <strong>{{ $member['trainer'] ?? __('غير محدد') }}</strong>
                        </div>
                    </div>

                    <div class="detail-item">
                        <i class="ri-calendar-event-line"></i>
                        <div>
                            <small>{{ __('تاريخ الانتهاء') }}</small>
                            <strong>{{ $member['end_date'] ?? 'N/A' }}</strong>
                        </div>
                    </div>

                    <div class="detail-item">
                        <i class="ri-time-line"></i>
                        <div>
                            <small>{{ __('الأيام المتبقية') }}</small>
                            <strong
                                class="{{ isset($member['days_left']) && $member['days_left'] < 0 ? 'text-danger' : (isset($member['days_left']) && $member['days_left'] < 7 ? 'text-warning' : 'text-success') }}">
                                {{ $member['days_left'] ?? 0 }} {{ __('يوم') }}
                            </strong>
                        </div>
                    </div>

                    @if (isset($member['last_visit']) && $member['last_visit'])
                        <div class="detail-item">
                            <i class="ri-history-line"></i>
                            <div>
                                <small>{{ __('آخر زيارة') }}</small>
                                <strong>{{ $member['last_visit'] }}</strong>
                            </div>
                        </div>
                    @endif

                    <div class="detail-item">
                        <i class="ri-phone-line"></i>
                        <div>
                            <small>{{ __('الهاتف') }}</small>
                            <strong>{{ $member['phone'] ?? 'N/A' }}</strong>
                        </div>
                    </div>
                </div>

                <button wire:click="clearMember" class="btn-clear-top">
                    <i class="ri-close-line"></i> {{ __('إخفاء') }}
                </button>
            </div>
        </div>
    @endif

    {{-- 📊 إحصائيات سريعة --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="stat-card-compact stat-today">
                <div class="stat-icon-compact">
                    <i class="ri-calendar-check-line"></i>
                </div>
                <div class="stat-info-compact">
                    <h4>{{ $stats['today'] ?? 0 }}</h4>
                    <p>{{ __('حضور اليوم') }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card-compact stat-members">
                <div class="stat-icon-compact">
                    <i class="ri-user-line"></i>
                </div>
                <div class="stat-info-compact">
                    <h4>{{ $stats['active_members'] ?? 0 }}</h4>
                    <p>{{ __('الأعضاء النشطون') }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card-compact stat-subscriptions">
                <div class="stat-icon-compact">
                    <i class="ri-vip-crown-line"></i>
                </div>
                <div class="stat-info-compact">
                    <h4>{{ $stats['active_subscriptions'] ?? 0 }}</h4>
                    <p>{{ __('الاشتراكات الفعالة') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- 🧩 القسم الرئيسي --}}
    <div class="row g-3">
        {{-- 🔍 مربع الإدخال --}}
        <div class="col-lg-5">
            <div class="scanner-card-compact">
                <div class="scanner-header-compact">
                    <i class="ri-qr-scan-2-line"></i>
                    <div>
                        <h6>{{ __('مسح الكود السريع') }}</h6>
                        <small>{{ __('امسح الباركود للتسجيل التلقائي') }}</small>
                    </div>
                </div>

                <div class="input-wrapper">
                    <i class="ri-barcode-line input-icon"></i>
                    <input id="member_code_input" type="text"
                        class="form-control form-control-lg text-center fw-bold"
                        placeholder="{{ __('امسح الباركود أو اكتب') }} (GYM-XXXXXX)" wire:model.defer="member_code"
                        wire:keydown.enter="searchMember" autocomplete="off" autofocus />
                </div>

                <div class="shortcuts-info">
                    <span><kbd>ESC</kbd> {{ __('مسح') }}</span>
                    <span><kbd>F1</kbd> {{ __('تركيز') }}</span>
                    <span><kbd>Enter</kbd> {{ __('بحث') }}</span>
                </div>
            </div>
        </div>

        {{-- 📋 آخر عمليات الحضور --}}
        <div class="col-lg-7">
            <div class="attendance-card-compact">
                <div class="attendance-header-compact">
                    <h6>
                        <i class="ri-history-line"></i>
                        {{ __('سجل الحضور (آخر') }} {{ $recentAttendances->count() ?? 0 }} {{ __('عمليات') }})
                    </h6>
                    <button class="btn-refresh-compact" wire:click="$refresh">
                        <i class="ri-refresh-line"></i>
                    </button>
                </div>

             <div class="attendance-list-compact">
    @forelse ($recentAttendances as $att)
        <div class="attendance-item-compact">
            <div class="attendance-avatar-compact">
                @if (isset($att->member->photo) && $att->member->photo)
                    <img src="{{ asset($att->member->photo) }}" alt="member">
                @else
                    <img src="{{ asset('assets/images/default-avatar.png') }}" alt="member">
                @endif
            </div>

            <div class="attendance-info-compact flex-grow-1">
                <strong>{{ $att->member->first_name ?? '' }} {{ $att->member->last_name ?? '' }}</strong>
                <small>{{ $att->member->code ?? 'N/A' }}</small>

                {{-- 🧩 تفاصيل إضافية --}}
                @php
                    $sub = \App\Models\Gym\MemberSubscription::where('member_id', $att->member_id)
                        ->latest('end_date')
                        ->first();
                    $lastVisit = \App\Models\Gym\Attendance::where('member_id', $att->member_id)
                        ->latest('checkin_at')
                        ->skip(1)
                        ->value('checkin_at'); // آخر زيارة قبل الحالية
                    $hasDue = $att->member->balance_due ?? 0; // عليك مستحقات ولا لأ
                @endphp

                <div class="extra-details mt-1">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <tbody>
                            <tr>
                                <td><strong>📱 {{ __('الهاتف') }}:</strong></td>
                                <td>{{ $att->member->phone ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td><strong>⚧️ {{ __('الجنس') }}:</strong></td>
                                <td>{{ $att->member->gender == 'male' ? __('ذكر') : ($att->member->gender == 'female' ? __('أنثى') : __('غير محدد')) }}</td>
                            </tr>
                            <tr>
                                <td><strong>🕒 {{ __('آخر زيارة') }}:</strong></td>
                                <td>{{ $lastVisit ? \Carbon\Carbon::parse($lastVisit)->format('Y-m-d H:i') : __('لا توجد') }}</td>
                            </tr>
                            <tr>
                                <td><strong>💰 {{ __('مستحقات') }}:</strong></td>
                                <td>
                                    @if ($hasDue > 0)
                                        <span class="badge bg-danger">{{ __('عليه') }} {{ $hasDue }} {{ __('ج') }}</span>
                                    @else
                                        <span class="badge bg-success">{{ __('لا يوجد') }}</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- ✅ تفاصيل الاشتراك --}}
                @if ($sub)
                    <div class="extra-details mt-2">
                        <span class="badge bg-light text-dark border">
                            🏋️‍♂️ {{ $sub->plan->name ?? __('خطة غير محددة') }}
                        </span>
                        <span class="badge bg-info text-white">
                            🎯 {{ $sub->trainer->name ?? __('مدرب غير محدد') }}
                        </span>
                        <span class="badge bg-warning text-dark">
                            ⏳ {{ \Carbon\Carbon::parse($sub->end_date)->format('Y-m-d') }}
                        </span>
                        @php
                            $days = \Carbon\Carbon::today()->diffInDays(\Carbon\Carbon::parse($sub->end_date), false);
                        @endphp
                        <span
                            class="badge {{ $days < 0 ? 'bg-danger' : ($days < 5 ? 'bg-warning text-dark' : 'bg-success') }}">
                            {{ $days >= 0 ? __('باقي :days يوم', ['days' => $days]) : __('منتهي منذ ') . abs($days) . __(' يوم') }}
                        </span>
                    </div>
                @endif
            </div>

            <div class="attendance-time-compact">
                <span>{{ $att->checkin_at->format('H:i') }}</span>
                <small>{{ $att->checkin_at->format('Y-m-d') }}</small>
            </div>

            <i class="ri-checkbox-circle-fill text-success"></i>
        </div>
    @empty
        <div class="empty-state-compact">
            <i class="ri-inbox-line"></i>
            <p>{{ __('لا توجد عمليات حضور') }}</p>
        </div>
    @endforelse
</div>


            </div>
        </div>
    </div>
</div>

<style>
    .member-card-top {
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        transition: all 0.3s ease;
    }

    .member-card-active {
        background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
    }

    .member-card-warning {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        animation: pulse-warning 2s infinite;
    }

    .member-card-expired {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        animation: pulse-danger 1.5s infinite;
    }

    @keyframes pulse-warning {

        0%,
        100% {
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        }

        50% {
            box-shadow: 0 4px 20px rgba(245, 158, 11, 0.6);
        }
    }

    @keyframes pulse-danger {

        0%,
        100% {
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        50% {
            box-shadow: 0 4px 20px rgba(239, 68, 68, 0.7);
        }
    }

    .subscription-alert {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        margin-top: 5px;
        animation: blink 1.5s infinite;
    }

    .alert-danger {
        background: rgba(255, 255, 255, 0.25);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.4);
    }

    .alert-warning {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    @keyframes blink {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.7;
        }
    }

    .member-card-content {
        display: grid;
        grid-template-columns: auto 1fr auto;
        gap: 20px;
        align-items: center;
    }

    .member-photo {
        position: relative;
    }

    .member-photo img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        border: 4px solid white;
        object-fit: cover;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .status-indicator {
        position: absolute;
        bottom: 8px;
        right: 8px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 3px solid white;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .status-active {
        background: var(--success);
    }

    .status-inactive {
        background: #94A3B8;
    }

    .member-main-info {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .member-display-name {
        color: white;
        font-size: 24px;
        font-weight: 700;
        margin: 0;
    }

    .member-display-code {
        color: rgba(255, 255, 255, 0.8);
        font-size: 14px;
        margin: 0;
        font-family: monospace;
    }

    .member-details-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        background: rgba(255, 255, 255, 0.15);
        padding: 15px;
        border-radius: 8px;
        backdrop-filter: blur(10px);
    }

    .detail-item {
        display: flex;
        align-items: center;
        gap: 10px;
        color: white;
    }

    .detail-item i {
        font-size: 24px;
        opacity: 0.9;
    }

    .detail-item small {
        display: block;
        font-size: 11px;
        opacity: 0.8;
    }

    .detail-item strong {
        display: block;
        font-size: 14px;
        font-weight: 600;
    }

    .btn-clear-top {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.3);
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .btn-clear-top:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: scale(1.05);
    }

    .stat-card-compact {
        background: var(--id-surface);
        border-radius: 8px;
        padding: 15px;
        display: flex;
        align-items: center;
        gap: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        border: 1px solid var(--border);
        transition: all 0.3s ease;
    }

    .stat-card-compact:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
    }

    .stat-icon-compact {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .stat-today .stat-icon-compact {
        background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
        color: white;
    }

    .stat-members .stat-icon-compact {
        background: linear-gradient(135deg, #16A34A 0%, #15803D 100%);
        color: white;
    }

    .stat-subscriptions .stat-icon-compact {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
    }

    .stat-info-compact h4 {
        font-size: 24px;
        font-weight: 700;
        margin: 0;
        color: var(--dark);
    }

    .stat-info-compact p {
        margin: 0;
        color: var(--id-muted);
        font-size: 13px;
    }

    .scanner-card-compact {
        background: var(--id-surface);
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        border: 2px solid var(--border);
    }

    .scanner-header-compact {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
    }

    .scanner-header-compact i {
        font-size: 32px;
        color: var(--primary);
    }

    .scanner-header-compact h6 {
        font-size: 16px;
        font-weight: 700;
        margin: 0;
        color: var(--dark);
    }

    .scanner-header-compact small {
        color: var(--id-muted);
        font-size: 12px;
    }

    .input-wrapper {
        position: relative;
        margin-bottom: 12px;
    }

    .input-icon {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 20px;
        color: #94A3B8;
        z-index: 2;
    }

    .form-control-lg {
        width: 100%;
        padding: 14px 40px 14px 14px;
        border: 2px solid var(--border);
        border-radius: 8px;
        font-size: 15px;
        font-weight: 600;
        text-align: center;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        background: var(--light);
    }

    .form-control-lg:focus {
        outline: none;
        border-color: var(--primary);
        background: var(--id-surface);
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    .shortcuts-info {
        display: flex;
        gap: 15px;
        justify-content: center;
        font-size: 12px;
        color: var(--id-muted);
    }

    .shortcuts-info kbd {
        background: var(--dark);
        color: #fff;
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 600;
    }

    .attendance-card-compact {
        background: var(--id-surface);
        border-radius: 8px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        border: 2px solid var(--border);
        height: 100%;
    }

    .attendance-header-compact {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 12px;
        border-bottom: 2px solid var(--border);
    }

    .attendance-header-compact h6 {
        font-size: 15px;
        font-weight: 700;
        color: var(--dark);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-refresh-compact {
        background: var(--light);
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: var(--dark);
    }

    .btn-refresh-compact:hover {
        background: var(--primary);
        color: white;
        transform: rotate(180deg);
    }

    .attendance-list-compact {
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-height: 400px;
        overflow-y: auto;
        padding-right: 5px;
    }

    .attendance-list-compact::-webkit-scrollbar {
        width: 5px;
    }

    .attendance-list-compact::-webkit-scrollbar-track {
        background: var(--light);
        border-radius: 8px;
    }

    .attendance-list-compact::-webkit-scrollbar-thumb {
        background: var(--id-border);
        border-radius: 8px;
    }

    .attendance-item-compact {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px;
        background: var(--light);
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .attendance-item-compact:hover {
        background: var(--id-surface-2);
        transform: translateX(-3px);
    }

    .attendance-avatar-compact img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 2px solid white;
        object-fit: cover;
    }

    .attendance-info-compact {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .attendance-info-compact strong {
        font-size: 14px;
        color: var(--dark);
    }

    .attendance-info-compact small {
        font-size: 11px;
        color: #94A3B8;
        font-family: monospace;
    }

    .attendance-time-compact {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 2px;
    }

    .attendance-time-compact span {
        font-weight: 700;
        color: var(--dark);
        font-size: 13px;
    }

    .attendance-time-compact small {
        color: #94A3B8;
        font-size: 10px;
    }

    .attendance-item-compact>i {
        font-size: 20px;
    }

    .empty-state-compact {
        text-align: center;
        padding: 40px 20px;
        color: #94A3B8;
    }

    .empty-state-compact i {
        font-size: 40px;
        display: block;
        margin-bottom: 10px;
    }

    @media (max-width: 992px) {
        .member-details-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .member-card-content {
            grid-template-columns: 1fr;
            text-align: center;
        }

        .member-photo {
            margin: 0 auto;
        }
    }

    @media (max-width: 768px) {
        .member-details-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
