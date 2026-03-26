<div class="container-fluid py-3" dir="rtl">
    {{-- ✅ التنبيهات --}}
    @if (session()->has('success'))
        <div class="alert alert-success shadow-sm rounded-pill text-center">{{ session('success') }}</div>
    @endif

    {{-- 🏷️ العنوان --}}
    <h4 class="fw-bold mb-3"><i class="ri-ticket-2-line text-primary"></i> إدارة الكوبونات والعروض المتقدمة</h4>

    {{-- 🧾 النموذج --}}
    <div class="card shadow-sm mb-4 border-0 rounded-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-bold">كود الكوبون</label>
                    <div class="input-group">
                        <input type="text" wire:model="code" class="form-control">
                        <button wire:click="generateCode" class="btn btn-outline-secondary">توليد</button>
                    </div>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">الاسم</label>
                    <input type="text" wire:model="name" class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">نوع الخصم</label>
                    <select wire:model="discount_type" class="form-select">
                        <option value="percentage">نسبة مئوية</option>
                        <option value="fixed">قيمة ثابتة</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">قيمة الخصم</label>
                    <input type="number" step="0.01" wire:model="discount_value" class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">الحد الأدنى للشراء</label>
                    <input type="number" step="0.01" wire:model="min_amount" class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">حد الاستخدام الكلي</label>
                    <input type="number" wire:model="usage_limit" class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">حد الاستخدام لكل مستخدم</label>
                    <input type="number" wire:model="usage_per_user" class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">تاريخ البداية</label>
                    <input type="date" wire:model="start_date" class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">تاريخ الانتهاء</label>
                    <input type="date" wire:model="end_date" class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">الحالة</label>
                    <select wire:model="status" class="form-select">
                        <option value="active">نشط</option>
                        <option value="inactive">غير نشط</option>
                        <option value="expired">منتهي</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">الخطة المخصصة (اختياري)</label>
                    <select wire:model="plan_id" class="form-select">
                        <option value="">كل الخطط</option>
                        @foreach ($plans as $plan)
                            <option value="{{ $plan->id }}">{{ $plan->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-center">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" wire:model="allow_with_offer"
                            id="allow_with_offer">
                        <label class="form-check-label fw-bold" for="allow_with_offer">يسمح باستخدامه مع عرض</label>
                    </div>
                </div>
            </div>

            <div class="mt-4 text-end">
                <button wire:click="save" class="btn btn-primary rounded-pill px-4">
                    <i class="ri-save-line"></i> {{ $isEdit ? 'تحديث الكوبون' : 'حفظ الكوبون' }}
                </button>
            </div>
        </div>
    </div>

    {{-- 📋 الجدول --}}
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead class="table-light">
                    <tr>
                        <th>الكود</th>
                        <th>الاسم</th>
                        <th>الخصم</th>
                        <th>الخطة</th>
                        <th>مع عرض</th>
                        <th>الاستخدام</th>
                        <th>الحالة</th>
                        <th>خيارات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($coupons as $coupon)
                        <tr>
                            <td>{{ $coupon->code }}</td>
                            <td>{{ $coupon->name }}</td>
                            <td>{{ $coupon->discount_value }} {{ $coupon->discount_type == 'percentage' ? '%' : 'ج.م' }}
                            </td>
                            <td>{{ $coupon->plan->name ?? 'كل الخطط' }}</td>
                            <td>{!! $coupon->allow_with_offer
                                ? '<i class="ri-checkbox-circle-line text-success"></i>'
                                : '<i class="ri-close-circle-line text-danger"></i>' !!}</td>
                            <td>{{ $coupon->used_count }} / {{ $coupon->usage_limit ?? 'غير محدود' }}</td>
                            <td>
                                <span
                                    class="badge bg-{{ $coupon->status == 'active' ? 'success' : ($coupon->status == 'expired' ? 'danger' : 'secondary') }}">
                                    {{ $coupon->status }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary"
                                    wire:click="edit({{ $coupon->id }})"><i class="ri-edit-2-line"></i></button>
                                <button class="btn btn-sm btn-outline-danger"
                                    wire:click="delete({{ $coupon->id }})"><i
                                        class="ri-delete-bin-line"></i></button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-muted">لا توجد كوبونات حالياً</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
