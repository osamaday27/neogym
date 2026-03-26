<div dir="rtl">

    {{-- ✅ Alerts --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-4 mb-3 shadow-sm" role="alert">
            <i class="ri-check-double-line me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-4 mb-3 shadow-sm" role="alert">
            <i class="ri-error-warning-line me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 🧾 Main Card --}}
    <div class="card border-0 rounded-4 shadow-lg">
        <div class="card-body p-4">
            <form wire:submit.prevent="save">

                {{-- 🔍 Member Search --}}
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="card border-primary border-2 rounded-4 h-100">
                            <div class="card-body">
                                <label class="form-label fw-bold text-dark">
                                    <i class="ri-user-search-line me-1"></i>البحث عن العضو
                                </label>
                                <div class="position-relative">
                                    <input type="text" wire:model.debounce.300ms="search_member"
                                        class="form-control form-control-lg rounded-pill shadow-sm pe-5"
                                        placeholder="ابحث بالاسم، الكود، الهاتف أو البريد الإلكتروني" autocomplete="off">
                                    <i class="ri-search-line position-absolute top-50 end-0 translate-middle text-muted me-3"></i>

                                    @if (!empty($memberResults))
                                        <ul class="list-group position-absolute w-100 shadow-lg mt-1"
                                            style="z-index:1000; max-height:300px; overflow-y:auto;">
                                            @foreach ($memberResults as $member)
                                                <li class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                                                    wire:click="selectMember({{ $member->id }})" style="cursor:pointer;">
                                                    <div>
                                                        <i class="ri-user-line me-2 text-dark"></i>
                                                        <strong>{{ $member->first_name }} {{ $member->last_name }}</strong>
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
                                    <small class="text-danger"><i class="ri-error-warning-line"></i> {{ $message }}</small>
                                @enderror

                                @if ($selectedMemberName)
                                    <div class="alert alert-success mt-3 py-2 rounded-pill shadow-sm">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span><i class="ri-user-check-line me-1"></i>
                                                <strong>{{ $selectedMemberName }}</strong></span>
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

                    {{-- Member Details --}}
                    @if ($selectedMember)
                        <div class="col-md-6">
                            <div class="card border-info border-2 rounded-4 h-100">
                                <div class="card-body">
                                    <h6 class="text-info fw-bold mb-3">
                                        <i class="ri-information-line me-1"></i>تفاصيل العضو
                                    </h6>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <small class="text-muted d-block">الحالة:</small>
                                            <span class="badge {{ $selectedMember->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                                                {{ $selectedMember->status == 'active' ? 'نشط' : 'غير نشط' }}
                                            </span>
                                        </div>
                                        @if ($selectedMember->email)
                                            <div class="col-6">
                                                <small class="text-muted d-block">البريد:</small>
                                                <small>{{ $selectedMember->email }}</small>
                                            </div>
                                        @endif
                                        @if ($selectedMember->phone)
                                            <div class="col-6">
                                                <small class="text-muted d-block">الهاتف:</small>
                                                <small>{{ $selectedMember->phone }}</small>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- 💼 Private Plan Details --}}
                <div class="card bg-light border-0 rounded-4 mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold text-dark mb-3"><i class="ri-vip-crown-line me-2"></i>تفاصيل الخطة الخاصة</h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">الخطة <span class="text-danger">*</span></label>
                                <select wire:model="plan_id" class="form-select form-select-lg rounded-pill shadow-sm">
                                    <option value="">اختر الخطة</option>
                                    @foreach ($plans as $plan)
                                        <option value="{{ $plan->id }}">
                                            {{ $plan->name }} - {{ number_format($plan->total_price, 2) }} ج
                                            ({{ $plan->duration_days }} يوم / {{ $plan->total_sessions }} جلسة)
                                        </option>
                                    @endforeach
                                </select>
                                @error('plan_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold">المدرب</label>
                                <select wire:model="trainer_id" class="form-select form-select-lg rounded-pill shadow-sm">
                                    <option value="">بدون مدرب</option>
                                    @foreach ($trainers as $trainer)
                                        <option value="{{ $trainer->id }}">
                                            {{ $trainer->first_name }} {{ $trainer->last_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label fw-bold">تاريخ البداية</label>
                                <input type="date" wire:model="start_date"
                                    class="form-control form-control-lg rounded-pill shadow-sm bg-white" readonly>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label fw-bold">تاريخ النهاية</label>
                                <input type="date" wire:model="end_date"
                                    class="form-control form-control-lg rounded-pill shadow-sm bg-white" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 🎁 Offers and Coupons --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="card border-warning border-2 rounded-4">
                            <div class="card-body">
                                <label class="form-label fw-bold text-warning">
                                    <i class="ri-percent-line me-1"></i>العرض الحالي
                                </label>
                                <select wire:model="offer_id" class="form-select form-select-lg rounded-pill shadow-sm">
                                    <option value="">بدون عرض</option>
                                    @foreach (\App\Models\Gym\Offer::where('status', 'active')->get() as $offer)
                                        <option value="{{ $offer->id }}">
                                            {{ $offer->name }}
                                            @if ($offer->type == 'percentage')
                                                (خصم {{ $offer->value }}%)
                                            @else
                                                (خصم {{ number_format($offer->value, 2) }} ج)
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-success border-2 rounded-4">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label fw-bold text-success mb-0">
                                        <i class="ri-ticket-2-line me-1"></i>كوبون الخصم
                                    </label>
                                    @if ($coupon_discount > 0)
                                        <span class="badge bg-success">
                                            <i class="ri-check-line"></i> مطبق
                                        </span>
                                    @endif
                                </div>

                                <div class="input-group input-group-lg">
                                    <input type="text" wire:model.defer="coupon_code"
                                        class="form-control border-success rounded-start-pill"
                                        placeholder="أدخل كود الكوبون" {{ $coupon_discount > 0 ? 'readonly' : '' }}>

                                    @if ($coupon_discount > 0)
                                        <button type="button" wire:click="removeCoupon"
                                            class="btn btn-danger rounded-end-pill px-4">
                                            <i class="ri-close-line"></i> إزالة
                                        </button>
                                    @else
                                        <button type="button" wire:click="applyCoupon"
                                            class="btn btn-success rounded-end-pill px-4">
                                            <i class="ri-check-line"></i> تطبيق
                                        </button>
                                    @endif
                                </div>

                                @if ($coupon_discount > 0 && $appliedCoupon)
                                    <div class="alert alert-success mt-3 mb-0 py-2 rounded-3 shadow-sm">
                                        <small>
                                            <i class="ri-information-line"></i>
                                            <strong>{{ $appliedCoupon->code }}</strong> -
                                            خصم: <strong>{{ number_format($coupon_discount, 2) }} ج</strong>
                                        </small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 💰 Payment Section --}}
                <div class="card bg-gradient-light border-0 rounded-4 mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold text-dark mb-3"><i class="ri-money-dollar-circle-line me-2"></i>تفاصيل الدفع</h5>

                        <div class="row g-3">
                            <div class="col-md-2">
                                <label class="form-label fw-bold">السعر</label>
                                <input type="number" step="0.01" wire:model="price"
                                    class="form-control form-control-lg rounded-pill text-center fw-bold shadow-sm">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-bold">الخصم</label>
                                <input type="number" step="0.01" wire:model="discount"
                                    class="form-control form-control-lg rounded-pill text-center fw-bold text-danger shadow-sm">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-bold">الإجمالي</label>
                                <input type="number" step="0.01" wire:model="total"
                                    class="form-control form-control-lg rounded-pill bg-success text-white fw-bold text-center"
                                    readonly>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-bold">المدفوع</label>
                                <input type="number" step="0.01" wire:model="paid_amount"
                                    class="form-control form-control-lg rounded-pill text-center fw-bold shadow-sm">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-bold">المتبقي</label>
                                <input type="number" wire:model="remaining_amount"
                                    class="form-control form-control-lg rounded-pill bg-warning text-center fw-bold shadow-sm"
                                    readonly>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-bold">طريقة الدفع</label>
                                <select wire:model="payment_method"
                                    class="form-select form-select-lg rounded-pill shadow-sm">
                                    <option value="cash">كاش</option>
                                    <option value="visa">فيزا</option>
                                    <option value="transfer">تحويل بنكي</option>
                                    <option value="coupon">كوبون</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 🗒️ Notes --}}
                <div class="card bg-light border-0 rounded-4 mb-4">
                    <div class="card-body">
                        <label class="form-label fw-bold"><i class="ri-file-text-line me-1"></i>ملاحظات إضافية</label>
                        <textarea wire:model="notes" rows="3" class="form-control shadow-sm rounded-4"
                            placeholder="اكتب أي ملاحظات هنا..."></textarea>
                    </div>
                </div>

                {{-- ✅ Actions --}}
                <div class="d-flex justify-content-between align-items-center gap-3">
                    <button type="button" wire:click="resetForm"
                        class="btn btn-outline-secondary btn-lg px-5 rounded-pill shadow-sm">
                        <i class="ri-refresh-line me-1"></i> إعادة تعيين
                    </button>

                    @if ($lastInvoiceId)
                        <button type="button" wire:click="update"
                            class="btn btn-warning btn-lg px-5 rounded-pill shadow-sm">
                            <i class="ri-edit-2-line me-1"></i> تحديث الاشتراك
                        </button>
                    @else
                        <button type="submit" class="btn btn-success btn-lg px-5 rounded-pill shadow-sm">
                            <i class="ri-save-3-line me-1"></i> حفظ و طباعة الفاتورة
                        </button>
                    @endif
                </div>

            </form>

            {{-- 🖨️ زر طباعة الفاتورة --}}
            @if ($lastInvoiceId)
                <div class="text-center mt-4">
                    <a href="{{ route('gym.private_plan_sales.print', $lastInvoiceId) }}" target="_blank"
                        class="btn btn-primary btn-lg rounded-pill px-5 shadow-lg">
                        <i class="ri-printer-line me-2"></i> طباعة الفاتورة
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- ✅ JavaScript --}}
<script>
    window.addEventListener('show-toast', event => {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: event.detail.type,
            title: event.detail.message,
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
    });

    window.addEventListener('open-new-window', event => {
        const url = event.detail.url;
        if (url) window.open(url, '', 'width=1000,height=800,left=200,top=100');
    });
</script>

{{-- ✅ Styles --}}
<style>
    .bg-gradient-light {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
    }

    .list-group-item-action:hover {
        background-color: #f8f9fa;
        transform: translateX(-5px);
        transition: all 0.2s;
    }
</style>
