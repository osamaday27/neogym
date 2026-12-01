<div>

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

    {{-- ===== شريط الفلاتر (يشبه شريط البحث في صورة المبيعات) ===== --}}
    <div class="card border-0 shadow-sm rounded-2 mb-3">
        <div class="card-body py-3">

            <form class="row g-2 align-items-end">

                {{-- البحث باسم الحصة --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold small mb-1">
                        {{ __('gym_trans.search_class_name') }}
                    </label>
                    <input type="text"
                           class="form-control"
                           placeholder="{{ __('gym_trans.search_class_name') }}"
                           wire:model="search">
                </div>

                {{-- اليوم --}}
                <div class="col-md-3">
                    <label class="form-label fw-semibold small mb-1">
                        {{ __('gym_trans.weekday') }}
                    </label>
                    <select class="form-select" wire:model="filter_weekday">
                        <option value="">{{ __('gym_trans.all_days') }}</option>
                        <option value="Saturday">{{ __('gym_trans.saturday') }}</option>
                        <option value="Sunday">{{ __('gym_trans.sunday') }}</option>
                        <option value="Monday">{{ __('gym_trans.monday') }}</option>
                        <option value="Tuesday">{{ __('gym_trans.tuesday') }}</option>
                        <option value="Wednesday">{{ __('gym_trans.wednesday') }}</option>
                        <option value="Thursday">{{ __('gym_trans.thursday') }}</option>
                        <option value="Friday">{{ __('gym_trans.friday') }}</option>
                    </select>
                </div>

                {{-- المدرب --}}
                <div class="col-md-3">
                    <label class="form-label fw-semibold small mb-1">
                        {{ __('gym_trans.trainer') }}
                    </label>
                    <select class="form-select" wire:model="filter_trainer_id">
                        <option value="">{{ __('gym_trans.all_trainers') }}</option>
                        @foreach ($trainers as $t)
                            <option value="{{ $t->id }}">
                                {{ $t->first_name . ' ' . $t->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- زر بحث شكلي (زي الصورة) + زر إضافة حصة --}}
                <div class="col-md-2 d-flex gap-2 justify-content-md-end mt-3 mt-md-0">

                    <button type="button"
                            class="btn btn-outline-primary w-50">
                        <i class="ri-search-line"></i>
                        {{ __('gym_trans.search') }}
                    </button>

                    <button type="button"
                            class="btn btn-success rounded-pill px-3 shadow-sm w-50"
                            wire:click="openCreateForm">
                        <i class="ri-add-circle-line"></i>
                        <span class="d-none d-xl-inline">
                            {{ __('gym_trans.add_new_class') }}
                        </span>
                    </button>

                </div>

            </form>

        </div>
    </div>

    {{-- ===== كارت الفورم (إضافة / تعديل حصة) ===== --}}
    @if ($showForm)
        <div class="card border-0 shadow-sm rounded-2 mb-3">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">
                    <i class="ri-calendar-check-line me-1"></i>
                    {{ $class_id ? __('gym_trans.edit_class') : __('gym_trans.add_new_class') }}
                </h6>

                <button type="button"
                        class="btn btn-outline-secondary btn-sm rounded-pill px-3"
                        wire:click="cancelForm">
                    <i class="ri-close-line"></i>
                    {{ __('gym_trans.cancel') ?? __('إلغاء') }}
                </button>
            </div>

            <div class="card-body">

                <form wire:submit.prevent="save" class="row g-3">

                    {{-- اسم الحصة --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            {{ __('gym_trans.class_name') }}
                        </label>
                        <input type="text"
                               class="form-control @error('name') is-invalid @enderror"
                               wire:model.defer="name"
                               placeholder="{{ __('gym_trans.class_name_placeholder') }}">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- المدرب --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            {{ __('gym_trans.trainer') }}
                        </label>
                        <select class="form-select @error('trainer_id') is-invalid @enderror"
                                wire:model.defer="trainer_id">
                            <option value="">{{ __('gym_trans.select_trainer') }}</option>
                            @foreach ($trainers as $t)
                                <option value="{{ $t->id }}">
                                    {{ $t->first_name . ' ' . $t->last_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('trainer_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- الغرفة --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            {{ __('gym_trans.room') }}
                        </label>
                        <input type="text"
                               class="form-control @error('room') is-invalid @enderror"
                               wire:model.defer="room"
                               placeholder="{{ __('gym_trans.room_placeholder') }}">
                        @error('room')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- السعة --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            {{ __('gym_trans.capacity') }}
                        </label>
                        <input type="number"
                               min="1"
                               class="form-control @error('capacity') is-invalid @enderror"
                               wire:model.defer="capacity"
                               placeholder="{{ __('gym_trans.capacity_placeholder') }}">
                        @error('capacity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- اليوم --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            {{ __('gym_trans.weekday') }}
                        </label>
                        <select class="form-select @error('weekday') is-invalid @enderror"
                                wire:model.defer="weekday">
                            <option value="">{{ __('gym_trans.select_weekday') }}</option>
                            <option value="Saturday">{{ __('gym_trans.saturday') }}</option>
                            <option value="Sunday">{{ __('gym_trans.sunday') }}</option>
                            <option value="Monday">{{ __('gym_trans.monday') }}</option>
                            <option value="Tuesday">{{ __('gym_trans.tuesday') }}</option>
                            <option value="Wednesday">{{ __('gym_trans.wednesday') }}</option>
                            <option value="Thursday">{{ __('gym_trans.thursday') }}</option>
                            <option value="Friday">{{ __('gym_trans.friday') }}</option>
                        </select>
                        @error('weekday')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- من / إلى --}}
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            {{ __('gym_trans.start_time') }}
                        </label>
                        <input type="time"
                               class="form-control @error('start_time') is-invalid @enderror"
                               wire:model.defer="start_time">
                        @error('start_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            {{ __('gym_trans.end_time') }}
                        </label>
                        <input type="time"
                               class="form-control @error('end_time') is-invalid @enderror"
                               wire:model.defer="end_time">
                        @error('end_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- ملاحظات --}}
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">
                            {{ __('gym_trans.notes') }}
                        </label>
                        <textarea class="form-control @error('notes') is-invalid @enderror"
                                  rows="3"
                                  wire:model.defer="notes"
                                  placeholder="{{ __('gym_trans.notes_placeholder') }}"></textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- أزرار --}}
                    <div class="col-12 d-flex justify-content-end gap-2">
                        <button type="button"
                                class="btn btn-outline-secondary rounded-pill px-4"
                                wire:click="cancelForm">
                            {{ __('gym_trans.cancel') ?? __('إلغاء') }}
                        </button>

                        <button type="submit"
                                class="btn btn-success rounded-pill px-4 shadow-sm">
                            <i class="ri-check-line me-1"></i>
                            {{ __('gym_trans.save_class') }}
                        </button>
                    </div>

                </form>

            </div>
        </div>
    @endif

    {{-- ===== عنوان الجدول الأزرق (مثل "نظرة عامة على المبيعات") ===== --}}
    <div class="card border-0 shadow-sm rounded-2">
        <div class="card-header bg-primary text-white rounded-top-4 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-white">
                <i class="ri-calendar-check-line me-1"></i>
                {{ __('gym_trans.classes_overview') ?? __('نظرة عامة على الحصص') }}
            </h6>
            <span class="small opacity-75 d-none d-md-inline">
                {{ __('gym_trans.classes_overview_hint') ?? __('قائمة بكل الحصص المجدولة الحالية.') }}
            </span>
        </div>

        {{-- جدول الحصص --}}
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:60px">#</th>
                        <th>{{ __('gym_trans.class_name') }}</th>
                        <th>{{ __('gym_trans.trainer') }}</th>
                        <th>{{ __('gym_trans.weekday') }}</th>
                        <th>{{ __('gym_trans.start_time') }}</th>
                        <th>{{ __('gym_trans.end_time') }}</th>
                        <th>{{ __('gym_trans.room') }}</th>
                        <th>{{ __('gym_trans.capacity') }}</th>
                        <th class="text-center" style="width:160px">
                            {{ __('gym_trans.actions') }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($classes as $index => $c)
                        <tr>
                            <td>{{ $classes->firstItem() + $index }}</td>
                            <td>{{ $c->name }}</td>
                            <td>{{ $c->trainer?->first_name . ' ' . $c->trainer?->last_name }}</td>
                            <td>{{ $c->weekday ? __('gym_trans.' . strtolower($c->weekday)) : '-' }}</td>
                            <td>{{ $c->start_time }}</td>
                            <td>{{ $c->end_time }}</td>
                            <td>{{ $c->room }}</td>
                            <td>{{ $c->capacity }}</td>

                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button type="button"
                                            class="btn btn-outline-primary"
                                            wire:click="editClass({{ $c->id }})">
                                        <i class="ri-edit-2-line"></i>
                                        {{ __('gym_trans.edit') }}
                                    </button>

                                    <button type="button"
                                            class="btn btn-outline-danger"
                                            onclick="confirmDelete({{ $c->id }})">
                                        <i class="ri-delete-bin-2-line"></i>
                                        {{ __('gym_trans.delete') }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="p-0"><x-irondesk.empty-state icon="calendar" title="{{ __('gym_trans.no_classes_found') }}" /></td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $classes->links('pagination::bootstrap-5') }}
    </div>

</div>

{{-- SweetAlert2 للحذف --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: '{{ __('gym_trans.delete_confirm_title') ?? __('تحذير') }}',
            text:  '{{ __('gym_trans.delete_confirm_text')  ?? __('هل أنت متأكد من حذف هذه الحصة؟ هذا الإجراء لا يمكن التراجع عنه.') }}',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#16A34A',
            cancelButtonColor: '#F97316',
            confirmButtonText: '{{ __('gym_trans.yes_delete') ?? __('نعم، احذف') }}',
            cancelButtonText:  '{{ __('gym_trans.cancel') ?? __('إلغاء') }}'
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.emit('deleteConfirmed', id);
                Swal.fire(
                    '{{ __('gym_trans.deleted') ?? __('تم الحذف') }}',
                    '{{ __('gym_trans.class_deleted_success') ?? __('تم حذف الحصة بنجاح.') }}',
                    'success'
                );
            }
        });
    }
</script>
