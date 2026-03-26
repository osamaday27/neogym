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

    {{-- ================== فلاتر أعلى الصفحة (نفس فكرة صفحة المبيعات) ================== --}}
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
                <div class="col-md-2">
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

                {{-- طريقة الدفع --}}
                <div class="col-md-2">
                    <label class="form-label fw-semibold">
                        {{ __('gym_trans.method') }}
                    </label>
                    <select class="form-select" wire:model="method">
                        <option value="">{{ __('gym_trans.all_methods') }}</option>
                        <option value="cash">{{ __('gym_trans.method_cash') }}</option>
                        <option value="card">{{ __('gym_trans.method_card') }}</option>
                        <option value="bank">{{ __('gym_trans.method_bank') }}</option>
                        <option value="online">{{ __('gym_trans.method_online') }}</option>
                    </select>
                </div>

                {{-- زر بحث (شكل فقط – Livewire يحدث تلقائيًا) --}}
                <div class="col-md-1">
                    <button type="button" class="btn btn-primary w-100 mt-3 mt-md-0" wire:click="$refresh">
                        <i class="ri-search-line"></i>
                        <span class="d-none d-md-inline">بحث</span>
                    </button>
                </div>

            </div>
        </div>
    </div>

    {{-- ================== كارد أزرق + جدول المدفوعات ================== --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <h5 class="mb-0 fw-bold text-white">
                <i class="ri-money-dollar-circle-line me-1"></i>
                {{ __('gym_trans.payments_management') }}
            </h5>

            {{-- زر إظهار / إخفاء فورم إضافة دفعة (زي أزرار أعلى المبيعات في الصورة) --}}
            <button class="btn btn-outline-light btn-sm rounded-pill px-3" type="button" data-bs-toggle="collapse"
                data-bs-target="#paymentCreateCollapse" aria-expanded="false" aria-controls="paymentCreateCollapse">
                <i class="ri-add-circle-line me-1"></i>
                {{ __('gym_trans.payment_add_new') }}
            </button>

        </div>

        {{-- ================== فورم إضافة دفعة (Collapse تحت الجدول) ================== --}}
        <div class="collapse mt-3" id="paymentCreateCollapse">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0 fw-semibold">
                        <i class="ri-add-circle-line me-1"></i>
                        {{ __('gym_trans.payment_add_new') }}
                    </h6>
                    <div class="form-text">
                        {{ __('gym_trans.payment_date_hint') }}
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

                        {{-- المبلغ --}}
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">
                                {{ __('gym_trans.amount') }}
                            </label>
                            <input type="number" step="0.01" min="0"
                                class="form-control @error('form_amount') is-invalid @enderror"
                                wire:model.defer="form_amount" placeholder="{{ __('gym_trans.amount_placeholder') }}">
                            @error('form_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- طريقة الدفع --}}
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">
                                {{ __('gym_trans.method') }}
                            </label>
                            <select class="form-select @error('form_method') is-invalid @enderror"
                                wire:model.defer="form_method">
                                <option value="cash">{{ __('gym_trans.method_cash') }}</option>
                                <option value="card">{{ __('gym_trans.method_card') }}</option>
                                <option value="bank">{{ __('gym_trans.method_bank') }}</option>
                                <option value="online">{{ __('gym_trans.method_online') }}</option>
                            </select>
                            @error('form_method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- التاريخ --}}
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">
                                {{ __('gym_trans.date') }}
                            </label>
                            <input type="date" class="form-control @error('form_date') is-invalid @enderror"
                                wire:model.defer="form_date">
                            @error('form_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                        {{-- ملاحظات --}}
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">
                                {{ __('gym_trans.notes') }}
                            </label>
                            <input type="text" class="form-control @error('form_notes') is-invalid @enderror"
                                wire:model.defer="form_notes" placeholder="{{ __('gym_trans.notes_optional') }}">
                            @error('form_notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- زر الحفظ --}}
                        <div class="col-12 d-flex justify-content-end">
                            <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">
                                <i class="ri-check-line me-1"></i>
                                {{ __('gym_trans.save_payment') }}
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        {{-- جدول المدفوعات --}}
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>{{ __('gym_trans.member') }}</th>
                        <th>{{ __('gym_trans.member_code') }}</th>
                        <th>{{ __('gym_trans.amount') }}</th>
                        <th>{{ __('gym_trans.method') }}</th>
                        <th>{{ __('gym_trans.date') }}</th>
                        <th>{{ __('gym_trans.notes') }}</th>
                        <th>{{ __('gym_trans.created_by') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $index => $p)
                        <tr>
                            <td>{{ $payments->firstItem() + $index }}</td>
                            <td>{{ $p->member?->first_name . ' ' . $p->member?->last_name }}</td>
                            <td>{{ $p->member?->code }}</td>
                            <td>{{ number_format($p->amount, 2) }}</td>
                            <td>
                                @switch($p->method)
                                    @case('card')
                                        <span class="badge bg-primary">{{ __('gym_trans.method_card') }}</span>
                                    @break

                                    @case('bank')
                                        <span class="badge bg-info">{{ __('gym_trans.method_bank') }}</span>
                                    @break

                                    @case('online')
                                        <span class="badge bg-warning text-dark">{{ __('gym_trans.method_online') }}</span>
                                    @break

                                    @default
                                        <span class="badge bg-success">{{ __('gym_trans.method_cash') }}</span>
                                @endswitch
                            </td>
                            <td>{{ optional($p->date)->format('Y-m-d') }}</td>
                            <td>{{ $p->notes }}</td>
                            <td>{{ $p->user?->name }}</td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-3">
                                    {{ __('gym_trans.no_payments_found') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $payments->links('pagination::bootstrap-5') }}
        </div>

    </div>
