<div dir="rtl">

    {{-- ✅ التنبيهات --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-2 mb-3 shadow-sm">
            <i class="ri-check-double-line me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 🔹 Tabs --}}
    <ul class="nav nav-pills mb-3 bg-white rounded-2 p-1 shadow-sm" role="tablist" style="border: 1px solid var(--id-border);">
        <li class="nav-item flex-fill">
            <button class="nav-link {{ $activeTab === 'list' ? 'active' : '' }} w-100 rounded-2"
                wire:click="setTab('list')">
                <i class="ri-list-check me-1"></i> {{ __('قائمة الجلسات الخاصة') }}
            </button>
        </li>
        <li class="nav-item flex-fill">
            <button class="nav-link {{ $activeTab === 'form' ? 'active' : '' }} w-100 rounded-2"
                wire:click="setTab('form')">
                <i class="ri-add-circle-line me-1"></i> {{ __('إضافة جلسة جديدة') }}
            </button>
        </li>
    </ul>

    {{-- 📋 المحتوى --}}
    <div class="tab-content">
        {{-- 🧾 قائمة الجلسات --}}
        @if ($activeTab === 'list')
            <div class="card border-0 rounded-2 shadow-sm">
                <div class="card-header bg-white py-2">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-4">
                            <h6 class="mb-0 fw-bold text-dark"><i class="ri-list-check me-1 text-primary"></i>{{ __('الجلسات الخاصة') }}</h6>
                        </div>
                        <div class="col-md-4">
                            <select wire:model.live="statusFilter" class="form-select form-select-sm">
                                <option value="">{{ __('كل الحالات') }}</option>
                                <option value="active">{{ __('نشطة') }}</option>
                                <option value="inactive">{{ __('غير نشطة') }}</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white"><i class="ri-search-line"></i></span>
                                <input type="text" class="form-control" wire:model.live.debounce.300ms="search"
                                    placeholder="{{ __('ابحث بالاسم أو المدرب...') }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                            <thead style="background: var(--id-surface-2);">
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('اسم الخطة') }}</th>
                                    <th>{{ __('المدرب') }}</th>
                                    <th>{{ __('المدة (يوم)') }}</th>
                                    <th>{{ __('عدد الجلسات') }}</th>
                                    <th>{{ __('مدة الجلسة (دقيقة)') }}</th>
                                    <th>{{ __('سعر الجلسة') }}</th>
                                    <th>{{ __('الإجمالي') }}</th>
                                    <th>{{ __('الحالة') }}</th>
                                    <th class="text-center">{{ __('إجراءات') }}</th>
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
                                            <x-irondesk.status-badge :status="$p->status" :label="$p->status == 'active' ? __('نشطة') : __('غير نشطة')" />
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <button wire:click="edit({{ $p->id }})"
                                                    class="btn btn-outline-primary">
                                                    <i class="ri-edit-2-line"></i>
                                                </button>
                                                <button wire:click="delete({{ $p->id }})"
                                                    onclick="confirm('{{ __('هل أنت متأكد من الحذف؟') }}')||event.stopImmediatePropagation()"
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
                                            {{ __('لا توجد جلسات خاصة حالياً') }}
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
            <div class="card border-0 rounded-2 shadow-sm">
                <div class="card-header border-0 text-white fw-bold"
                    style="background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);">
                    <i class="ri-add-circle-line me-1"></i>
                    {{ $selected_id ? __('تعديل خطة الجلسة الخاصة') : __('إضافة خطة جلسة جديدة') }}
                </div>

                <div class="card-body">
                    <form wire:submit.prevent="save" class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('اسم الخطة') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" wire:model="name"
                                placeholder="{{ __('مثال: خطة تدريب شخصية مكثفة') }}">
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('المدرب') }} <span class="text-danger">*</span></label>
                            <select class="form-select form-select-sm" wire:model="trainer_id">
                                <option value="">{{ __('اختر المدرب') }}</option>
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
                            <label class="form-label fw-semibold">{{ __('المدة (بالأيام)') }}</label>
                            <input type="number" class="form-control form-control-sm" wire:model="duration_days">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">{{ __('عدد الجلسات') }}</label>
                            <input type="number" class="form-control form-control-sm" wire:model="total_sessions">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">{{ __('مدة الجلسة (دقيقة)') }}</label>
                            <input type="number" class="form-control form-control-sm" wire:model="session_duration">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">{{ __('سعر الجلسة (جنيه)') }}</label>
                            <input type="number" step="0.01" class="form-control form-control-sm"
                                wire:model="price_per_session">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">{{ __('الإجمالي (تلقائي)') }}</label>
                            <input type="number" step="0.01" class="form-control form-control-sm bg-light"
                                wire:model="total_price" readonly>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">{{ __('مدة التنبيه قبل الانتهاء (يوم)') }}</label>
                            <input type="number" class="form-control form-control-sm"
                                wire:model="notify_before_end">
                        </div>

                        <div class="col-md-12">
                            <label class="form-label fw-semibold">{{ __('الوصف') }}</label>
                            <textarea class="form-control form-control-sm" rows="2" wire:model="description"
                                placeholder="{{ __('اكتب ملاحظات أو تفاصيل إضافية...') }}"></textarea>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">{{ __('الحالة') }}</label>
                            <select class="form-select form-select-sm" wire:model="status">
                                <option value="active">{{ __('نشطة') }}</option>
                                <option value="inactive">{{ __('غير نشطة') }}</option>
                            </select>
                        </div>

                        <div class="col-12 text-end mt-3 border-top pt-3">
                            <button type="submit" class="btn btn-success btn-sm px-4 rounded-pill">
                                <i class="ri-save-line me-1"></i> {{ __('حفظ') }}
                            </button>
                            <button type="button" class="btn btn-light btn-sm px-4 rounded-pill"
                                wire:click="setTab('list')">
                                <i class="ri-close-line me-1"></i> {{ __('إلغاء') }}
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
        color: var(--id-muted);
        font-size: 0.9rem;
    }

    .nav-pills .nav-link.active {
        background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
        color: white;
    }

    .table tbody tr:hover {
        background-color: var(--id-surface-2);
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #F97316;
        box-shadow: 0 0 0 0.1rem rgba(94, 114, 228, 0.25);
    }
</style>
