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

    {{-- ================== شريط الفلاتر العلوي (نفس ستايل المبيعات) ================== --}}
    <div class="card border-0 shadow-sm rounded-4 mb-3">
        <div class="card-body">
            <div class="row g-2 align-items-end">

                {{-- البحث باسم / كود العضو --}}
                <div class="col-md-3">
                    <label class="form-label fw-semibold">
                        {{ __('gym_trans.search_member') }}
                    </label>
                    <input type="text" class="form-control" placeholder="{{ __('gym_trans.search_member') }}"
                        wire:model.debounce.500ms="search">
                </div>

                {{-- من تاريخ --}}
                <div class="col-md-2">
                    <label class="form-label fw-semibold">
                        {{ __('gym_trans.date_from') ?? 'من تاريخ' }}
                    </label>
                    <input type="date" class="form-control" wire:model="date_from">
                </div>

                {{-- إلى تاريخ --}}
                <div class="col-md-2">
                    <label class="form-label fw-semibold">
                        {{ __('gym_trans.date_to') ?? 'إلى تاريخ' }}
                    </label>
                    <input type="date" class="form-control" wire:model="date_to">
                </div>

                {{-- العضو --}}
                <div class="col-md-3">
                    <label class="form-label fw-semibold">
                        {{ __('gym_trans.member') }}
                    </label>
                    <select class="form-select" wire:model="member_id">
                        <option value="">{{ __('gym_trans.all_members') }}</option>
                        @foreach ($members as $m)
                            <option value="{{ $m->id }}">
                                {{ $m->code }} - {{ $m->first_name . ' ' . $m->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- المصدر --}}
                <div class="col-md-2">
                    <label class="form-label fw-semibold">
                        {{ __('gym_trans.source') }}
                    </label>
                    <select class="form-select" wire:model="source">
                        <option value="">{{ __('gym_trans.all_sources') }}</option>
                        <option value="manual">{{ __('gym_trans.source_manual') }}</option>
                        <option value="reception">{{ __('gym_trans.source_reception') }}</option>
                        <option value="gate">{{ __('gym_trans.source_gate') }}</option>
                    </select>
                </div>

            </div>
        </div>
    </div>

    {{-- ================== كارد أزرق + جدول الحضور ================== --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <h5 class="mb-0 fw-bold text-white">
                <i class="ri-user-follow-line me-1"></i>
                {{ __('gym_trans.attendance_management') }}
            </h5>

            {{-- زر إظهار / إخفاء فورم إضافة حضور يدوي --}}
            <button class="btn btn-outline-light btn-sm rounded-pill px-3" type="button" data-bs-toggle="collapse"
                data-bs-target="#attendanceCreateCollapse" aria-expanded="false"
                aria-controls="attendanceCreateCollapse">
                <i class="ri-add-circle-line me-1"></i>
                {{ __('gym_trans.attendance_add_manual') }}
            </button>
        </div>

        {{-- ================== فورم إضافة حضور يدوي (Collapse تحت الجدول) ================== --}}
        <div class="collapse mt-3" id="attendanceCreateCollapse">
            <div class="card border-0 shadow-sm rounded-4 mb-3">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0 fw-semibold">
                            <i class="ri-add-circle-line me-1"></i>
                            {{ __('gym_trans.attendance_add_manual') }}
                        </h6>
                        <div class="form-text">
                            {{ __('gym_trans.checkin_now_hint') }}
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <form wire:submit.prevent="save" class="row g-3 align-items-end">

                        {{-- العضو --}}
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">
                                {{ __('gym_trans.member') }}
                            </label>
                            <select class="form-select @error('form_member_id') is-invalid @enderror"
                                wire:model.defer="form_member_id">
                                <option value="">{{ __('gym_trans.select_member') }}</option>
                                @foreach ($members as $m)
                                    <option value="{{ $m->id }}">
                                        {{ $m->code }} - {{ $m->first_name . ' ' . $m->last_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('form_member_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- وقت الحضور --}}
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">
                                {{ __('gym_trans.checkin_at') }}
                            </label>
                            <input type="datetime-local"
                                class="form-control @error('form_checkin_at') is-invalid @enderror"
                                wire:model.defer="form_checkin_at">
                            @error('form_checkin_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- المصدر --}}
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">
                                {{ __('gym_trans.source') }}
                            </label>
                            <select class="form-select @error('form_source') is-invalid @enderror"
                                wire:model.defer="form_source">
                                <option value="manual">{{ __('gym_trans.source_manual') }}</option>
                                <option value="reception">{{ __('gym_trans.source_reception') }}</option>
                                <option value="gate">{{ __('gym_trans.source_gate') }}</option>
                            </select>
                            @error('form_source')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- زر الحفظ --}}
                        <div class="col-md-2 d-flex justify-content-end">
                            <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm w-100">
                                <i class="ri-check-line me-1"></i>
                                {{ __('gym_trans.save_attendance') }}
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        {{-- جدول الحضور --}}
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>{{ __('gym_trans.member') }}</th>
                        <th>{{ __('gym_trans.member_code') }}</th>
                        <th>{{ __('gym_trans.checkin_at') }}</th>
                        <th>{{ __('gym_trans.source') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attendances as $index => $a)
                        <tr>
                            <td>{{ $attendances->firstItem() + $index }}</td>
                            <td>{{ $a->member?->first_name . ' ' . $a->member?->last_name }}</td>
                            <td>{{ $a->member?->code }}</td>
                            <td>{{ optional($a->checkin_at)->format('Y-m-d H:i') }}</td>
                            <td>
                                @switch($a->source)
                                    @case('gate')
                                        <span class="badge bg-info">{{ __('gym_trans.source_gate') }}</span>
                                    @break

                                    @case('reception')
                                        <span class="badge bg-primary">{{ __('gym_trans.source_reception') }}</span>
                                    @break

                                    @default
                                        <span class="badge bg-success">{{ __('gym_trans.source_manual') }}</span>
                                @endswitch
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">
                                    {{ __('gym_trans.no_attendance_found') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $attendances->links('pagination::bootstrap-5') }}
        </div>

    </div>
