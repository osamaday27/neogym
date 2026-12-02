<div dir="rtl">

    {{-- Toast Notifications System 
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">
        <div id="liveToast" class="toast align-items-center border-0 shadow-lg" role="alert" aria-live="assertive"
            aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body fw-bold" id="toastMessage"></div>
                <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>--}}

    {{-- Success/Error Messages --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-2 mb-3 shadow-sm" role="alert">
            <i class="ri-check-double-line me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-2 mb-3 shadow-sm" role="alert">
            <i class="ri-error-warning-line me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Main Card --}}
    <div class="card border-0 rounded-2 shadow-lg">
       
        <div class="card-body p-4">
            <form wire:submit.prevent="save">

                {{-- Member Search Section --}}
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="card border-primary border-2 rounded-2 h-100">
                            <div class="card-body">
                                <label class="form-label fw-bold text-dark">
                                    <i class="ri-user-search-line me-1"></i>{{ __('البحث عن العضو') }}
                                </label>
                                <div class="position-relative">
                                    <input type="text" wire:model.debounce.300ms="search_member"
                                        class="form-control form-control-lg rounded-pill shadow-sm pe-5"
                                        placeholder="{{ __('ابحث بالاسم، الكود، الهاتف أو البريد الإلكتروني') }}"
                                        autocomplete="off">
                                    <i class="ri-search-line position-absolute top-50 end-0 translate-middle text-muted me-3"></i>

                                    @if (!empty($memberResults))
                                        <ul class="list-group position-absolute w-100 shadow-lg mt-1"
                                            style="z-index:1000; max-height:300px; overflow-y:auto;">
                                            @foreach ($memberResults as $member)
                                                <li class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                                                    wire:click="selectMember({{ $member->id }})"
                                                    style="cursor:pointer;">
                                                    <div>
                                                        <i class="ri-user-line me-2 text-dark"></i>
                                                        <strong>{{ $member->first_name }}
                                                            {{ $member->last_name }}</strong>
                                                        <span class="badge bg-secondary ms-2">{{ $member->code }}</span>
                                                    </div>
                                                    <small class="text-muted">
                                                        @if ($member->phone)
                                                            <i class="ri-phone-line"></i> {{ $member->phone }}
                                                        @endif
                                                    </small>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                                @error('member_id')
                                    <small class="text-danger"><i class="ri-error-warning-line"></i>
                                        {{ $message }}</small>
                                @enderror

                                @if ($selectedMemberName)
                                    <div class="alert alert-success mt-3 py-2 rounded-pill shadow-sm">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span>
                                                <i class="ri-user-check-line me-1"></i>
                                                <strong>{{ $selectedMemberName }}</strong>
                                            </span>
                                            <button type="button" wire:click="clearMember"
                                                class="btn btn-sm btn-outline-danger rounded-circle">
                                                <i class="ri-close-line"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Member Details Card --}}
                    @if ($selectedMember)
                        <div class="col-md-6">
                            <div class="card border-info border-2 rounded-2 h-100">
                                <div class="card-body">
                                    <h6 class="text-info fw-bold mb-3">
                                        <i class="ri-information-line me-1"></i>{{ __('تفاصيل العضو') }}
                                    </h6>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <small class="text-muted d-block">{{ __('الحالة') }}:</small>
                                            <x-irondesk.status-badge :status="$selectedMember->status" :label="$selectedMember->status == 'active' ? __('نشط') : __('غير نشط')" />
                                        </div>
                                        @if ($selectedMember->email)
                                            <div class="col-6">
                                                <small class="text-muted d-block">{{ __('البريد') }}:</small>
                                                <small>{{ $selectedMember->email }}</small>
                                            </div>
                                        @endif
                                        @if ($selectedMember->phone)
                                            <div class="col-6">
                                                <small class="text-muted d-block">{{ __('الهاتف') }}:</small>
                                                <small>{{ $selectedMember->phone }}</small>
                                            </div>
                                        @endif
                                        @if ($selectedMember->subscriptions && $selectedMember->subscriptions->count() > 0)
                                            <div class="col-12 mt-2">
                                                <small class="text-muted d-block mb-1">{{ __('آخر الاشتراكات') }}:</small>
                                                @foreach ($selectedMember->subscriptions->take(2) as $sub)
                                                    <div class="badge bg-light text-dark border mb-1">
                                                        {{ $sub->plan->name ?? 'N/A' }} -
                                                        {{ \Carbon\Carbon::parse($sub->end_date)->format('Y-m-d') }}
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Subscription Details --}}
                <div class="card bg-light border-0 rounded-2 mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold text-dark mb-3">
                            <i class="ri-file-list-3-line me-2"></i>{{ __('تفاصيل الاشتراك') }}
                        </h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">
                                    <i class="ri-vip-crown-line me-1"></i>{{ __('خطة الاشتراك') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <select wire:model="plan_id" class="form-select form-select-lg rounded-pill shadow-sm">
                                    <option value="">{{ __('اختر الخطة') }}</option>
                                    @foreach ($plans as $plan)
                                        <option value="{{ $plan->id }}">
                                            {{ $plan->name }} - {{ number_format($plan->price, 2) }} {{ __('ج') }}
                                            ({{ $plan->duration_days }} {{ __('يوم') }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('plan_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">
                                    <i class="ri-team-line me-1"></i>{{ __('المدرب (اختياري)') }}
                                </label>
                                <select wire:model="trainer_id" class="form-select form-select-lg rounded-pill shadow-sm">
                                    <option value="">{{ __('بدون مدرب') }}</option>
                                    @foreach ($trainers as $trainer)
                                        <option value="{{ $trainer->id }}">
                                            {{ $trainer->first_name }} {{ $trainer->last_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">
                                    <i class="ri-user-settings-line me-1"></i>{{ __('القائم بالبيع') }}
                                </label>
                                <select wire:model="sales_user_id"
                                    class="form-select form-select-lg rounded-pill shadow-sm">
                                    <option value="{{ auth()->id() }}">{{ __('أنا') }} ({{ auth()->user()->name }})</option>
                                    @foreach ($salesUsers as $user)
                                        @if ($user->id !== auth()->id())
                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">
                                    <i class="ri-calendar-line me-1"></i>{{ __('تاريخ البداية') }}
                                </label>
                                <input type="date" wire:model="start_date"
                                    class="form-control form-control-lg rounded-pill shadow-sm bg-white" readonly>
                                @error('start_date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">
                                    <i class="ri-calendar-check-line me-1"></i>{{ __('تاريخ النهاية') }}
                                </label>
                                <input type="date" wire:model="end_date"
                                    class="form-control form-control-lg rounded-pill shadow-sm bg-white" readonly>
                                @error('end_date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">
                                    <i class="ri-repeat-line me-1"></i>{{ __('التجديد التلقائي') }}
                                </label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" wire:model="auto_renew"
                                        id="autoRenew" style="width: 3em; height: 1.5em;">
                                    <label class="form-check-label fw-bold ms-2" for="autoRenew">
                                        {{ $auto_renew ? __('مفعل') : __('غير مفعل') }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Offers and Coupons Section --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="card border-warning border-2 rounded-2">
                            <div class="card-body">
                                <label class="form-label fw-bold text-warning">
                                    <i class="ri-percent-line me-1"></i>{{ __('العرض الحالي') }}
                                </label>
                                <select wire:model="offer_id" class="form-select form-select-lg rounded-pill shadow-sm">
                                    <option value="">{{ __('بدون عرض') }}</option>
                                    @foreach ($offers as $offer)
                                        <option value="{{ $offer->id }}">
                                            {{ $offer->name }}
                                            @if ($offer->type == 'percentage')
                                                ({{ __('خصم') }} {{ $offer->value }}%)
                                            @else
                                                ({{ __('خصم') }} {{ number_format($offer->value, 2) }} {{ __('ج') }})
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-success border-2 rounded-2">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label fw-bold text-success mb-0">
                                        <i class="ri-ticket-2-line me-1"></i>{{ __('كوبون الخصم') }}
                                    </label>
                                    @if ($coupon_discount > 0)
                                        <span class="badge bg-success">
                                            <i class="ri-check-line"></i> {{ __('مطبق') }}
                                        </span>
                                    @endif
                                </div>

                                <div class="input-group input-group-lg">
                                    <input type="text" wire:model.defer="coupon_code"
                                        class="form-control border-success rounded-start-pill"
                                        placeholder="{{ __('أدخل كود الكوبون') }}" {{ $coupon_discount > 0 ? 'readonly' : '' }}>

                                    @if ($coupon_discount > 0)
                                        <button type="button" wire:click="removeCoupon"
                                            class="btn btn-danger rounded-end-pill px-4">
                                            <i class="ri-close-line"></i> {{ __('إزالة') }}
                                        </button>
                                    @else
                                        <button type="button" wire:click="applyCoupon"
                                            class="btn btn-success rounded-end-pill px-4">
                                            <i class="ri-check-line"></i> {{ __('تطبيق') }}
                                        </button>
                                    @endif
                                </div>

                                @if ($coupon_discount > 0 && $appliedCoupon)
                                    <div class="alert alert-success mt-3 mb-0 py-2 rounded-2 shadow-sm">
                                        <small>
                                            <i class="ri-information-line"></i>
                                            <strong>{{ $appliedCoupon->code }}</strong> -
                                            {{ __('خصم') }}: <strong>{{ number_format($coupon_discount, 2) }} {{ __('ج') }}</strong>
                                        </small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Payment Details --}}
                <div class="card bg-gradient-light border-0 rounded-2 mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold text-dark mb-0">
                                <i class="ri-money-dollar-circle-line me-2"></i>{{ __('تفاصيل الدفع') }}
                            </h5>
                            <button type="button" wire:click="toggleMultiplePayments"
                                class="btn btn-sm {{ $enableMultiplePayments ? 'btn-primary' : 'btn-outline-primary' }} rounded-pill">
                                <i class="ri-wallet-3-line me-1"></i>
                                {{ $enableMultiplePayments ? __('دفعات متعددة مفعلة') : __('تفعيل دفعات متعددة') }}
                            </button>
                        </div>

                        @if (!$enableMultiplePayments)
                            <div class="row g-3">
                                <div class="col-md-2">
                                    <label class="form-label fw-bold">{{ __('السعر الأصلي') }}</label>
                                    <input type="number" step="0.01" wire:model="price"
                                        class="form-control form-control-lg rounded-pill shadow-sm text-center fw-bold">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-bold">{{ __('الخصم') }}</label>
                                    <input type="number" step="0.01" wire:model="discount"
                                        class="form-control form-control-lg rounded-pill shadow-sm text-center fw-bold text-danger">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-bold">{{ __('الإجمالي') }}</label>
                                    <input type="number" step="0.01" wire:model="total"
                                        class="form-control form-control-lg rounded-pill bg-success text-white fw-bold text-center"
                                        readonly>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-bold">{{ __('المدفوع') }}</label>
                                    <input type="number" step="0.01" wire:model="paid_amount"
                                        class="form-control form-control-lg rounded-pill shadow-sm text-center fw-bold text-dark">
                                    @error('paid_amount')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-bold">{{ __('المتبقي') }}</label>
                                    <input type="number" step="0.01" wire:model="remaining_amount"
                                        class="form-control form-control-lg rounded-pill bg-warning text-dark fw-bold text-center"
                                        readonly>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label fw-bold">{{ __('طريقة الدفع') }}</label>
                                    <select wire:model="payment_method"
                                        class="form-select form-select-lg rounded-pill shadow-sm">
                                        <option value="cash">{{ __('كاش') }}</option>
                                        <option value="visa">{{ __('فيزا') }}</option>
                                        <option value="transfer">{{ __('تحويل بنكي') }}</option>
                                        <option value="coupon">{{ __('كوبون') }}</option>
                                    </select>
                                </div>
                            </div>
                        @else
                            {{-- Multiple Payments Section --}}
                            <div class="card border-primary mb-3">
                                <div class="card-body">
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">{{ __('السعر الأصلي') }}</label>
                                            <input type="number" step="0.01" wire:model="price"
                                                class="form-control form-control-lg rounded-pill shadow-sm text-center fw-bold"
                                                readonly>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">{{ __('الخصم') }}</label>
                                            <input type="number" step="0.01" wire:model="discount"
                                                class="form-control form-control-lg rounded-pill shadow-sm text-center fw-bold text-danger"
                                                readonly>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">{{ __('الإجمالي المطلوب') }}</label>
                                            <input type="number" step="0.01" wire:model="total"
                                                class="form-control form-control-lg rounded-pill bg-success text-white fw-bold text-center"
                                                readonly>
                                        </div>
                                    </div>

                                    <hr>

                                    <h6 class="fw-bold mb-3">
                                        <i class="ri-file-list-line me-1"></i>{{ __('الدفعات') }}
                                    </h6>

                                    @foreach ($payments as $index => $payment)
                                        <div class="card mb-2 border-secondary">
                                            <div class="card-body p-3">
                                                <div class="row g-2 align-items-center">
                                                    <div class="col-md-3">
                                                        <label class="form-label small mb-1">{{ __('المبلغ') }}</label>
                                                        <input type="number" step="0.01"
                                                            wire:model="payments.{{ $index }}.amount"
                                                            wire:change="calculatePaymentsTotal"
                                                            class="form-control form-control-sm rounded-pill">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label small mb-1">{{ __('الطريقة') }}</label>
                                                        <select wire:model="payments.{{ $index }}.method"
                                                            class="form-select form-select-sm rounded-pill">
                                                            <option value="cash">{{ __('كاش') }}</option>
                                                            <option value="visa">{{ __('فيزا') }}</option>
                                                            <option value="transfer">{{ __('تحويل') }}</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label small mb-1">{{ __('المرجع') }}</label>
                                                        <input type="text"
                                                            wire:model="payments.{{ $index }}.reference"
                                                            class="form-control form-control-sm rounded-pill"
                                                            placeholder="{{ __('رقم المرجع') }}">
                                                    </div>
                                                    <div class="col-md-2">
                                                        <label class="form-label small mb-1">{{ __('ملاحظة') }}</label>
                                                        <input type="text" wire:model="payments.{{ $index }}.notes"
                                                            class="form-control form-control-sm rounded-pill"
                                                            placeholder="{{ __('ملاحظة') }}">
                                                    </div>
                                                    <div class="col-md-1 text-center">
                                                        <button type="button"
                                                            wire:click="removePayment({{ $index }})"
                                                            class="btn btn-sm btn-danger rounded-circle mt-4">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                    <button type="button" wire:click="addPayment"
                                        class="btn btn-outline-primary rounded-pill w-100 mt-2">
                                        <i class="ri-add-line me-1"></i>{{ __('إضافة دفعة') }}
                                    </button>

                                    <div class="row g-3 mt-3">
                                        <div class="col-md-6">
                                            <div class="alert alert-info mb-0">
                                                <strong>{{ __('إجمالي المدفوع') }}:</strong>
                                                {{ number_format($paid_amount, 2) }} {{ __('ج') }}
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div
                                                class="alert {{ $remaining_amount > 0 ? 'alert-warning' : 'alert-success' }} mb-0">
                                                <strong>{{ __('المتبقي') }}:</strong>
                                                {{ number_format($remaining_amount, 2) }} {{ __('ج') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Payment Status Badge --}}
                        <div class="text-center mt-3">
                            <span
                                class="badge
                                {{ $payment_status == 'paid' ? 'bg-success' : ($payment_status == 'partial' ? 'bg-warning' : 'bg-danger') }}
                                px-4 py-2 rounded-pill fs-6">
                                <i
                                    class="ri-{{ $payment_status == 'paid' ? 'check-double' : ($payment_status == 'partial' ? 'time' : 'close') }}-line me-1"></i>
                                {{ __('حالة الدفع') }}:
                                {{ $payment_status == 'paid' ? __('مدفوع بالكامل') : ($payment_status == 'partial' ? __('مدفوع جزئياً') : __('غير مدفوع')) }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Notes Section --}}
                <div class="card bg-light border-0 rounded-2 mb-4">
                    <div class="card-body">
                        <label class="form-label fw-bold">
                            <i class="ri-file-text-line me-1"></i>{{ __('ملاحظات إضافية') }}
                        </label>
                        <textarea wire:model="notes" rows="3" class="form-control shadow-sm rounded-2"
                            placeholder="{{ __('اكتب أي ملاحظات هنا...') }}"></textarea>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="d-flex justify-content-between align-items-center gap-3">
                    <button type="button" wire:click="resetForm"
                        class="btn btn-outline-secondary btn-lg px-5 rounded-pill shadow-sm">
                        <i class="ri-refresh-line me-1"></i> {{ __('إعادة تعيين') }}
                    </button>

                    <div class="d-flex gap-2">
                        <button type="button" wire:click="previewInvoice"
                            class="btn btn-outline-info btn-lg px-5 rounded-pill shadow-sm">
                            <i class="ri-eye-line me-1"></i> {{ __('معاينة') }}
                        </button>
                        <button type="submit" class="btn btn-success btn-lg px-5 rounded-pill shadow-sm">
                            <i class="ri-save-3-line me-1"></i> {{ __('حفظ الاشتراك') }}
                        </button>
                    </div>
                </div>
            </form>

            {{-- Print Invoice Button (After Save) --}}
            @if ($lastInvoiceId)
                <div class="text-center mt-4">
                    <a href="{{ route('gym.invoice.print', $lastInvoiceId) }}" target="_blank"
                        class="btn btn-primary btn-lg rounded-pill px-5 shadow-lg">
                        <i class="ri-printer-line me-2"></i> {{ __('طباعة الفاتورة') }}
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Invoice Preview Modal --}}
    @if ($showInvoicePreview)
        <div class="modal fade show d-block" style="background: rgba(0,0,0,0.5);" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content rounded-2 shadow-lg">
                    <div class="modal-header bg-primary text-white rounded-top-4">
                        <h5 class="modal-title"><i class="ri-file-text-line me-2"></i>{{ __('معاينة الفاتورة') }}</h5>
                        <button type="button" wire:click="closePreview" class="btn-close btn-close-white"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="invoice-preview">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold">{{ __('العضو') }}:</td>
                                    <td>{{ $selectedMemberName }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">{{ __('الخطة') }}:</td>
                                    <td>{{ $plan_id ? $plans->find($plan_id)->name : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">{{ __('الفترة') }}:</td>
                                    <td>{{ $start_date }} {{ __('إلى') }} {{ $end_date }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">{{ __('السعر الأصلي') }}:</td>
                                    <td>{{ number_format($price, 2) }} {{ __('ج') }}</td>
                                </tr>
                                @if ($discount > 0)
                                    <tr>
                                        <td class="fw-bold text-danger">{{ __('الخصم') }}:</td>
                                        <td class="text-danger">- {{ number_format($discount, 2) }} {{ __('ج') }}</td>
                                    </tr>
                                @endif
                                <tr class="table-success">
                                    <td class="fw-bold fs-5">{{ __('الإجمالي') }}:</td>
                                    <td class="fw-bold fs-5">{{ number_format($total, 2) }} {{ __('ج') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">{{ __('المدفوع') }}:</td>
                                    <td class="text-dark">{{ number_format($paid_amount, 2) }} {{ __('ج') }}</td>
                                </tr>
                                @if ($remaining_amount > 0)
                                    <tr>
                                        <td class="fw-bold text-warning">{{ __('المتبقي') }}:</td>
                                        <td class="text-warning">{{ number_format($remaining_amount, 2) }} {{ __('ج') }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" wire:click="closePreview"
                            class="btn btn-secondary rounded-pill px-4">{{ __('إغلاق') }}</button>
                        <button type="button" wire:click="save"
                            class="btn btn-success rounded-pill px-4">{{ __('تأكيد وحفظ') }}</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Renewal Confirmation Alert --}}
    @if ($confirmRenew === false && isset($member_id) && isset($plan_id))
        @php
            $existing = \App\Models\Gym\MemberSubscription::where('member_id', $member_id)
                ->where('status', 'active')
                ->where('end_date', '>=', now())
                ->latest('end_date')
                ->first();
        @endphp

        @if ($existing)
            <div class="position-fixed bottom-0 start-50 translate-middle-x mb-4" style="z-index: 9999; width: 90%; max-width: 600px;">
                <div class="alert alert-warning border-0 rounded-2 shadow-lg p-4 mb-0">
                    <h5 class="fw-bold mb-3 text-center text-dark">
                        <i class="ri-alert-line me-2"></i>{{ __('يوجد اشتراك نشط حالياً!') }}
                    </h5>
                    <p class="text-center mb-3">
                        {{ __('العضو') }}: <strong>{{ $selectedMemberName }}</strong><br>
                        {{ __('الخطة') }}: <strong>{{ \App\Models\Gym\MembershipPlan::find($plan_id)->name ?? '' }}</strong><br>
                        {{ __('تاريخ الانتهاء') }}: <strong>{{ \Carbon\Carbon::parse($existing->end_date)->format('Y-m-d') }}</strong>
                    </p>
                    <div class="d-flex justify-content-center gap-3">
                        <button wire:click="confirmRenewal" class="btn btn-success rounded-pill px-4">
                            <i class="ri-check-line me-1"></i> {{ __('تمديد الاشتراك') }}
                        </button>
                        <button wire:click="$set('confirmRenew', true)"
                            class="btn btn-outline-secondary rounded-pill px-4">
                            <i class="ri-close-line me-1"></i> {{ __('إلغاء') }}
                        </button>
                    </div>
                </div>
            </div>
        @endif
    @endif

</div>

{{-- JavaScript for Toast Notifications --}}
<script>
    window.addEventListener('show-toast', event => {
        const toast = document.getElementById('liveToast');
        const message = document.getElementById('toastMessage');
        const toastElement = new bootstrap.Toast(toast);

        // Set message and color
        message.textContent = event.detail.message;
        toast.classList.remove('bg-success', 'bg-danger', 'bg-warning', 'bg-info', 'text-white');

        switch (event.detail.type) {
            case 'success':
                toast.classList.add('bg-success', 'text-white');
                break;
            case 'error':
                toast.classList.add('bg-danger', 'text-white');
                break;
            case 'warning':
                toast.classList.add('bg-warning');
                break;
            case 'info':
                toast.classList.add('bg-info', 'text-white');
                break;
        }

        toastElement.show();
    });

    window.addEventListener('subscription-saved', event => {
        // Can add custom logic here after save
        console.log('Subscription saved:', event.detail);
    });
</script>

<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
    }

    .bg-gradient-light {
        background: linear-gradient(135deg, #F8FAFC 0%, #E2E8F0 100%);
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #F97316;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
    }


  
    .list-group-item-action:hover {
        background-color: var(--id-surface-2);
        transform: translateX(-5px);
        transition: all 0.2s;
    }

  
    .toast.show {
        animation: slideInRight 0.3s ease-out;
    }
</style>
<script>
window.addEventListener('open-new-window', event => {
    const url = event.detail.url;
    if (url) {
        window.open(url, '', 'width=1000,height=800,left=200,top=100');
    }
});
</script>
