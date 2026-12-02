<div dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

    {{-- ✅ التنبيهات --}}
    @foreach (['success' => 'ri-check-double-line', 'error' => 'ri-error-warning-line'] as $flash => $flashIcon)
        @if (session()->has($flash))
            <div class="alert alert-{{ $flash === 'error' ? 'danger' : 'success' }} alert-dismissible fade show mb-3">
                <i class="{{ $flashIcon }} me-2"></i> {{ session($flash) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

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
                            <select wire:model="statusFilter" class="form-select form-select-sm">
                                <option value="">{{ __('كل الحالات') }}</option>
                                <option value="active">{{ __('نشطة') }}</option>
                                <option value="inactive">{{ __('غير نشطة') }}</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white"><i class="ri-search-line"></i></span>
                                <input type="text" class="form-control" wire:model.debounce.300ms="search"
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
            @php
                $field = fn ($name) => 'form-control' . ($errors->has($name) ? ' is-invalid' : '');
                $select = fn ($name) => 'form-select' . ($errors->has($name) ? ' is-invalid' : '');
            @endphp
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title"><i class="ri-{{ $selected_id ? 'edit-2' : 'add-circle' }}-line"></i>
                        {{ $selected_id ? __('تعديل خطة الجلسة الخاصة') : __('إضافة خطة جلسة جديدة') }}</h5>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger d-flex align-items-center gap-2 py-2">
                            <i class="ri-error-warning-line"></i>{{ __('يرجى مراجعة الحقول المحددة باللون الأحمر') }} ({{ $errors->count() }})
                        </div>
                    @endif

                    <form wire:submit.prevent="save" class="row g-3" novalidate>
                        <div class="col-md-6">
                            <label class="form-label" for="pp-name">{{ __('اسم الخطة') }} <span class="text-danger">*</span></label>
                            <input id="pp-name" type="text" class="{{ $field('name') }}" wire:model.lazy="name" maxlength="150"
                                placeholder="{{ __('مثال: خطة تدريب شخصية مكثفة') }}">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="pp-trainer">{{ __('المدرب') }} <span class="text-danger">*</span></label>
                            <select id="pp-trainer" class="{{ $select('trainer_id') }}" wire:model="trainer_id">
                                <option value="">{{ __('اختر المدرب') }}</option>
                                @foreach ($trainers as $t)
                                    <option value="{{ $t->id }}">{{ $t->first_name . ' ' . $t->last_name }}</option>
                                @endforeach
                            </select>
                            @error('trainer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="pp-days">{{ __('المدة (بالأيام)') }} <span class="text-danger">*</span></label>
                            <input id="pp-days" type="number" min="1" max="365" step="1" class="{{ $field('duration_days') }}" wire:model.lazy="duration_days">
                            @error('duration_days')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="pp-sessions">{{ __('عدد الجلسات') }} <span class="text-danger">*</span></label>
                            <input id="pp-sessions" type="number" min="1" max="200" step="1" class="{{ $field('total_sessions') }}" wire:model.lazy="total_sessions">
                            @error('total_sessions')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="pp-length">{{ __('مدة الجلسة (دقيقة)') }} <span class="text-danger">*</span></label>
                            <input id="pp-length" type="number" min="15" max="240" step="5" class="{{ $field('session_duration') }}" wire:model.lazy="session_duration">
                            @error('session_duration')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="pp-price">{{ __('سعر الجلسة (جنيه)') }} <span class="text-danger">*</span></label>
                            <input id="pp-price" type="number" min="1" step="0.01" class="{{ $field('price_per_session') }}" wire:model.lazy="price_per_session">
                            @error('price_per_session')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="pp-total">{{ __('الإجمالي (تلقائي)') }}</label>
                            <div class="input-group">
                                <input id="pp-total" type="text" class="form-control fw-bold" value="{{ number_format((float) $total_price, 2) }}" readonly tabindex="-1">
                                <span class="input-group-text">{{ __('ج.م') }}</span>
                            </div>
                            <div class="form-text">{{ __('سعر الجلسة × عدد الجلسات') }}</div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="pp-notify">{{ __('مدة التنبيه قبل الانتهاء (يوم)') }} <span class="text-danger">*</span></label>
                            <input id="pp-notify" type="number" min="0" max="30" step="1" class="{{ $field('notify_before_end') }}" wire:model.lazy="notify_before_end">
                            @error('notify_before_end')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-8">
                            <label class="form-label" for="pp-desc">{{ __('الوصف') }}</label>
                            <textarea id="pp-desc" class="{{ $field('description') }}" rows="2" maxlength="500" wire:model.lazy="description"
                                placeholder="{{ __('اكتب ملاحظات أو تفاصيل إضافية...') }}"></textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="pp-status">{{ __('الحالة') }} <span class="text-danger">*</span></label>
                            <select id="pp-status" class="{{ $select('status') }}" wire:model="status">
                                <option value="active">{{ __('نشطة') }}</option>
                                <option value="inactive">{{ __('غير نشطة') }}</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12 d-flex justify-content-end gap-2 border-top pt-3">
                            <button type="button" class="btn btn-light" wire:click="setTab('list')">
                                <i class="ri-close-line"></i> {{ __('إلغاء') }}
                            </button>
                            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save">
                                <span wire:loading.remove wire:target="save"><i class="ri-save-line"></i></span>
                                <span wire:loading wire:target="save" class="spinner-border spinner-border-sm"></span>
                                {{ __('حفظ') }}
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
