<div dir="rtl">

    {{-- ✅ التنبيهات --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 mb-3 shadow-sm">
            <i class="ri-check-double-line me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 🔹 Tabs --}}
    <ul class="nav nav-pills mb-3 bg-white rounded-3 p-1 shadow-sm" role="tablist" style="border: 1px solid #e0e0e0;">
        <li class="nav-item flex-fill">
            <button class="nav-link {{ $activeTab === 'list' ? 'active' : '' }} w-100 rounded-2"
                wire:click="setTab('list')">
                <i class="ri-list-check me-1"></i> قائمة الجلسات الخاصة
            </button>
        </li>
        <li class="nav-item flex-fill">
            <button class="nav-link {{ $activeTab === 'form' ? 'active' : '' }} w-100 rounded-2"
                wire:click="setTab('form')">
                <i class="ri-add-circle-line me-1"></i> إضافة جلسة جديدة
            </button>
        </li>
    </ul>

    {{-- 📋 المحتوى --}}
    <div class="tab-content">
        {{-- 🧾 قائمة الجلسات --}}
        @if ($activeTab === 'list')
            <div class="card border-0 rounded-3 shadow-sm">
                <div class="card-header bg-white py-2">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-4">
                            <h6 class="mb-0 fw-bold text-dark"><i class="ri-list-check me-1 text-primary"></i>الجلسات
                                الخاصة</h6>
                        </div>
                        <div class="col-md-4">
                            <select wire:model.live="statusFilter" class="form-select form-select-sm">
                                <option value="">كل الحالات</option>
                                <option value="active">نشطة</option>
                                <option value="inactive">غير نشطة</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white"><i class="ri-search-line"></i></span>
                                <input type="text" class="form-control" wire:model.live.debounce.300ms="search"
                                    placeholder="ابحث بالاسم أو المدرب...">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                            <thead style="background: #f5f5f5;">
                                <tr>
                                    <th>#</th>
                                    <th>اسم الخطة</th>
                                    <th>المدرب</th>
                                    <th>المدة (يوم)</th>
                                    <th>عدد الجلسات</th>
                                    <th>مدة الجلسة (دقيقة)</th>
                                    <th>سعر الجلسة</th>
                                    <th>الإجمالي</th>
                                    <th>الحالة</th>
                                    <th class="text-center">إجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($plans as $p)
                                    <tr>
                                        <td>{{ $p->id }}</td>
                                        <td><strong>{{ $p->name }}</strong></td>
                                        <td>{{ $p->trainer ? $p->trainer->first_name . ' ' . $p->trainer->last_name : '-' }}
                                        </td>
                                        <td>{{ $p->duration_days }}</td>
                                        <td>{{ $p->total_sessions }}</td>
                                        <td>{{ $p->session_duration }}</td>
                                        <td>{{ number_format($p->price_per_session, 2) }}</td>
                                        <td class="fw-bold text-success">{{ number_format($p->total_price, 2) }}</td>
                                        <td>
                                            <span
                                                class="badge rounded-pill {{ $p->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $p->status == 'active' ? 'نشطة' : 'غير نشطة' }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <button wire:click="edit({{ $p->id }})"
                                                    class="btn btn-outline-primary">
                                                    <i class="ri-edit-2-line"></i>
                                                </button>
                                                <button wire:click="delete({{ $p->id }})"
                                                    onclick="confirm('هل أنت متأكد من الحذف؟')||event.stopImmediatePropagation()"
                                                    class="btn btn-outline-danger">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center py-4 text-muted">
                                            <i class="ri-information-line fs-4"></i>
                                            لا توجد جلسات خاصة حالياً
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer bg-white border-0 py-2">
                    {{ $plans->links() }}
                </div>
            </div>
        @endif

        {{-- 🧩 نموذج الإضافة والتعديل --}}
        @if ($activeTab === 'form')
            <div class="card border-0 rounded-3 shadow-sm">
                <div class="card-header border-0 text-white fw-bold"
                    style="background: linear-gradient(135deg, #5e72e4 0%, #825ee4 100%);">
                    <i class="ri-add-circle-line me-1"></i>
                    {{ $selected_id ? 'تعديل خطة الجلسة الخاصة' : 'إضافة خطة جلسة جديدة' }}
                </div>

                <div class="card-body">
                    <form wire:submit.prevent="save" class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">اسم الخطة <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" wire:model="name"
                                placeholder="مثال: خطة تدريب شخصية مكثفة">
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">المدرب <span class="text-danger">*</span></label>
                            <select class="form-select form-select-sm" wire:model="trainer_id">
                                <option value="">اختر المدرب</option>
                                @foreach ($trainers as $t)
                                    <option value="{{ $t->id }}">
                                        {{ $t->first_name . ' ' . $t->last_name }}
                                    </option>
                                @endforeach

                            </select>
                            @error('trainer_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">المدة (بالأيام)</label>
                            <input type="number" class="form-control form-control-sm" wire:model="duration_days">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">عدد الجلسات</label>
                            <input type="number" class="form-control form-control-sm" wire:model="total_sessions">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">مدة الجلسة (دقيقة)</label>
                            <input type="number" class="form-control form-control-sm" wire:model="session_duration">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">سعر الجلسة (جنيه)</label>
                            <input type="number" step="0.01" class="form-control form-control-sm"
                                wire:model="price_per_session">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">الإجمالي (تلقائي)</label>
                            <input type="number" step="0.01" class="form-control form-control-sm bg-light"
                                wire:model="total_price" readonly>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">مدة التنبيه قبل الانتهاء (يوم)</label>
                            <input type="number" class="form-control form-control-sm"
                                wire:model="notify_before_end">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-semibold">الوصف</label>
                            <textarea class="form-control form-control-sm" rows="2" wire:model="description"
                                placeholder="اكتب ملاحظات أو تفاصيل إضافية..."></textarea>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">الحالة</label>
                            <select class="form-select form-select-sm" wire:model="status">
                                <option value="active">نشطة</option>
                                <option value="inactive">غير نشطة</option>
                            </select>
                        </div>

                        <div class="col-12 text-end mt-3 border-top pt-3">
                            <button type="submit" class="btn btn-success btn-sm px-4 rounded-pill">
                                <i class="ri-save-line me-1"></i> حفظ
                            </button>
                            <button type="button" class="btn btn-light btn-sm px-4 rounded-pill"
                                wire:click="setTab('list')">
                                <i class="ri-close-line me-1"></i> إلغاء
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>

<style>
    .nav-pills .nav-link {
        transition: all 0.2s ease;
        color: #616161;
        font-size: 0.9rem;
    }

    .nav-pills .nav-link.active {
        background: linear-gradient(135deg, #5e72e4 0%, #825ee4 100%);
        color: white;
    }

    .table tbody tr:hover {
        background-color: #f9f9f9;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #5e72e4;
        box-shadow: 0 0 0 0.1rem rgba(94, 114, 228, 0.25);
    }
</style>
