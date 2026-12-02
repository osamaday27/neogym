<div dir="rtl">

    {{-- ✅ تنبيهات --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-2 mb-3" style="background: #DCFCE7;">
            <div class="d-flex align-items-center">
                <i class="ri-check-double-line fs-5 me-2" style="color: #16A34A;"></i>
                <div style="color: #155724;">
                    <strong>{{ __('تم!') }}</strong> {{ session('success') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 📊 إحصائيات --}}
    <div class="row g-2 mb-3">
        <div class="col-md-3 col-6">
            <div class="card border-0 rounded-2" style="background: var(--id-primary-50);">
                <div class="card-body p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold mb-0 text-primary">{{ \App\Models\Gym\SubscriptionPlan::count() }}</h4>
                        <small class="text-primary">{{ __('إجمالي الخطط') }}</small>
                    </div>
                    <i class="ri-file-list-3-line fs-3 text-primary" style="opacity:.3"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 rounded-2" style="background:#DCFCE7;">
                <div class="card-body p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold mb-0 text-success">
                            {{ \App\Models\Gym\SubscriptionPlan::where('status', 'active')->count() }}</h4>
                        <small class="text-success">{{ __('نشطة') }}</small>
                    </div>
                    <i class="ri-check-line fs-3 text-success" style="opacity:.3"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 rounded-2" style="background: var(--id-primary-50);">
                <div class="card-body p-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="fw-bold mb-0 text-warning">
                            {{ \App\Models\Gym\SubscriptionPlan::where('status', 'inactive')->count() }}</h4>
                        <small class="text-warning">{{ __('متوقفة') }}</small>
                    </div>
                    <i class="ri-pause-circle-line fs-3 text-warning" style="opacity:.3"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- 🔹 التبويبات --}}
    <ul class="nav nav-pills mb-3 bg-white rounded-2 p-1 shadow-sm" role="tablist">
        <li class="nav-item flex-fill">
            <button class="nav-link {{ $activeTab === 'list' ? 'active' : '' }} w-100 rounded-2"
                wire:click="setTab('list')">
                <i class="ri-list-check me-1"></i>{{ __('قائمة الخطط') }}
            </button>
        </li>
        <li class="nav-item flex-fill">
            <button class="nav-link {{ $activeTab === 'form' ? 'active' : '' }} w-100 rounded-2"
                wire:click="setTab('form')">
                <i class="ri-add-line me-1"></i>{{ __('إضافة / تعديل خطة') }}
            </button>
        </li>
    </ul>

    {{-- المحتوى --}}
    <div class="tab-content">

        {{-- 📋 قائمة الخطط --}}
        @if ($activeTab === 'list')
            <div class="card border-0 shadow-sm rounded-2">
                <div class="card-header bg-white border-0 py-2">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-4">
                            <h6 class="fw-bold mb-0 text-secondary"><i class="ri-list-check me-1 text-primary"></i>{{ __('قائمة الخطط') }}</h6>
                        </div>
                        <div class="col-md-4">
                            <select wire:model.live="statusFilter" class="form-select form-select-sm">
                                <option value="">{{ __('كل الحالات') }}</option>
                                <option value="active">{{ __('نشطة') }}</option>
                                <option value="inactive">{{ __('متوقفة') }}</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white"><i class="ri-search-line"></i></span>
                                <input type="text" wire:model.live.debounce.300ms="search" class="form-control"
                                    placeholder="{{ __('ابحث باسم الخطة...') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead style="background:var(--id-surface-2);">
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('اسم الخطة') }}</th>
                                    <th>{{ __('المدة (يوم)') }}</th>
                                    <th>{{ __('السعر') }}</th>
                                    <th>{{ __('التنبيه قبل الانتهاء') }}</th>
                                    <th>{{ __('الحالة') }}</th>
                                    <th class="text-center">{{ __('إجراءات') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($plans as $p)
                                    <tr>
                                        <td>{{ $p->id }}</td>
                                        <td><strong>{{ $p->name }}</strong></td>
                                        <td>{{ $p->duration_days }}</td>
                                        <td>{{ number_format($p->price, 2) }} {{ __('جنيه') }}</td>
                                        <td>{{ $p->notify_before_end }} {{ __('يوم') }}</td>
                                        <td>
                                            <x-irondesk.status-badge :status="$p->status" :label="$p->status == 'active' ? __('نشطة') : __('متوقفة')" />
                                        </td>
                                        <td class="text-center">
                                            <button wire:click="edit({{ $p->id }})"
                                                class="btn btn-outline-primary btn-sm"><i
                                                    class="ri-edit-line"></i></button>
                                            <button wire:click="delete({{ $p->id }})"
                                                onclick="confirm('{{ __('هل تريد حذف الخطة؟') }}')||event.stopImmediatePropagation()"
                                                class="btn btn-outline-danger btn-sm"><i
                                                    class="ri-delete-bin-line"></i></button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">{{ __('لا توجد خطط حالياً') }}</td>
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

        {{-- ➕ نموذج الإضافة --}}
        @if ($activeTab === 'form')
            <div class="card border-0 rounded-2 shadow-sm">
                <div class="card-header border-0 py-2"
                    style="background: linear-gradient(135deg,#F97316 0%,#EA580C 100%);">
                    <h6 class="text-white mb-0 fw-bold"><i
                            class="ri-add-line me-1"></i>{{ $selected_id ? __('تعديل خطة') : __('إضافة خطة جديدة') }}</h6>
                </div>

                <div class="card-body">
                    <form wire:submit.prevent="save" class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label fw-semibold mb-1">{{ __('اسم الخطة') }}</label>
                            <input type="text" wire:model="name" class="form-control form-control-sm">
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold mb-1">{{ __('المدة (يوم)') }}</label>
                            <input type="number" wire:model="duration_days" class="form-control form-control-sm">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold mb-1">{{ __('السعر') }}</label>
                            <input type="number" wire:model="price" step="0.01"
                                class="form-control form-control-sm">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold mb-1">{{ __('عدد الحصص بالأسبوع') }}</label>
                            <input type="number" wire:model="sessions_per_week"
                                class="form-control form-control-sm">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold mb-1">{{ __('إجمالي عدد الحصص') }}</label>
                            <input type="number" wire:model="total_sessions" class="form-control form-control-sm">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold mb-1">{{ __('حصص الاستضافة') }}</label>
                            <input type="number" wire:model="guest_sessions" class="form-control form-control-sm">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold mb-1">{{ __('أيام الاستضافة') }}</label>
                            <div class="d-flex flex-wrap gap-2">
                                @php
                                    $days = [__('السبت'), __('الأحد'), __('الاثنين'), __('الثلاثاء'), __('الأربعاء'), __('الخميس'), __('الجمعة')];
                                @endphp
                                @foreach ($days as $day)
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" wire:model="guest_days"
                                            value="{{ $day }}" id="day_{{ $day }}">
                                        <label class="form-check-label"
                                            for="day_{{ $day }}">{{ $day }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold mb-1">{{ __('تنبيه قبل الانتهاء (يوم)') }}</label>
                            <input type="number" wire:model="notify_before_end"
                                class="form-control form-control-sm">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold mb-1">{{ __('الحالة') }}</label>
                            <select wire:model="status" class="form-select form-select-sm">
                                <option value="active">{{ __('نشطة') }}</option>
                                <option value="inactive">{{ __('متوقفة') }}</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold mb-1">{{ __('الوصف') }}</label>
                            <textarea wire:model="description" class="form-control form-control-sm" rows="2"></textarea>
                        </div>

                        <div class="col-12 text-end mt-3 pt-2 border-top">
                            <button type="submit" class="btn btn-success btn-sm px-4 rounded-pill">
                                <i class="ri-save-line me-1"></i>{{ __('حفظ') }}
                            </button>
                            <button type="button" class="btn btn-light btn-sm px-4 rounded-pill"
                                wire:click="setTab('list')">
                                <i class="ri-close-line me-1"></i>{{ __('إلغاء') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>

<style>
    .nav-pills .nav-link.active {
        background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
        color: white;
    }

    .nav-pills .nav-link:hover:not(.active) {
        background-color: var(--id-surface-2);
    }

    .table tbody tr:hover {
        background: var(--id-surface-2);
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #F97316;
        box-shadow: 0 0 0 0.1rem rgba(94, 114, 228, 0.25);
    }
</style>
