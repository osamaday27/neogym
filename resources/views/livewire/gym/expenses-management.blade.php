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

    {{-- شريط علوي (فلتر + زر إضافة) بنفس روح صفحة المبيعات --}}
    <div class="card border-0 shadow-sm rounded-2 mb-3">
        <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">

            <div class="flex-grow-1 w-100">
                <div class="row g-2 align-items-end">

                    {{-- البحث --}}
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            {{ __('gym_trans.search_expense_title') }}
                        </label>
                        <input type="text" class="form-control"
                            placeholder="{{ __('gym_trans.search_expense_title') }}" wire:model.debounce.500ms="search">
                    </div>

                    {{-- من تاريخ --}}
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">
                            {{ __('gym_trans.date_from') }}
                        </label>
                        <input type="date" class="form-control" wire:model="date_from">
                    </div>

                    {{-- إلى تاريخ --}}
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">
                            {{ __('gym_trans.date_to') }}
                        </label>
                        <input type="date" class="form-control" wire:model="date_to">
                    </div>

                    {{-- نوع المصروف --}}
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">
                            {{ __('gym_trans.expense_category') }}
                        </label>
                        <select class="form-select" wire:model="filter_category">
                            <option value="">{{ __('gym_trans.all_categories') }}</option>
                            <option value="fixed">{{ __('gym_trans.expense_cat_fixed') }}</option>
                            <option value="operational">{{ __('gym_trans.expense_cat_operational') }}</option>
                            <option value="marketing">{{ __('gym_trans.expense_cat_marketing') }}</option>
                            <option value="equipment">{{ __('gym_trans.expense_cat_equipment') }}</option>
                            <option value="extra">{{ __('gym_trans.expense_cat_extra') }}</option>
                        </select>
                    </div>

                    {{-- طريقة الدفع --}}
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">
                            {{ __('gym_trans.method') }}
                        </label>
                        <select class="form-select" wire:model="filter_method">
                            <option value="">{{ __('gym_trans.all_methods') }}</option>
                            <option value="cash">{{ __('gym_trans.method_cash') }}</option>
                            <option value="card">{{ __('gym_trans.method_card') }}</option>
                            <option value="bank">{{ __('gym_trans.method_bank') }}</option>
                            <option value="online">{{ __('gym_trans.method_online') }}</option>
                        </select>
                    </div>

                </div>
            </div>

            {{-- زر إضافة مصروف جديد --}}
            <div class="text-end">
                <button type="button" class="btn btn-success rounded-pill px-4 shadow-sm" wire:click="openCreateForm">
                    <i class="ri-wallet-3-line me-1"></i>
                    {{ __('gym_trans.expense_add_new') }}
                </button>
            </div>

        </div>
    </div>

    {{-- فورم إضافة / تعديل --}}
    @if ($showForm)
        <div class="card border-0 shadow-sm rounded-2 mb-3">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">
                    <i class="ri-edit-box-line me-1"></i>
                    {{ $expense_id ? __('gym_trans.expense_edit_title') : __('gym_trans.expense_add_new') }}
                </h5>

                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-3"
                    wire:click="cancelForm">
                    <i class="ri-close-line"></i>
                    {{ __('gym_trans.cancel') }}
                </button>
            </div>

            <div class="card-body">
                <form wire:submit.prevent="save" class="row g-3">

                    {{-- التاريخ --}}
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            {{ __('gym_trans.expense_date') }}
                        </label>
                        <input type="date" class="form-control @error('expense_date') is-invalid @enderror"
                            wire:model.defer="expense_date">
                        @error('expense_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- النوع --}}
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            {{ __('gym_trans.expense_category') }}
                        </label>
                        <select class="form-select @error('category') is-invalid @enderror" wire:model.defer="category">
                            <option value="fixed">{{ __('gym_trans.expense_cat_fixed') }}</option>
                            <option value="operational">{{ __('gym_trans.expense_cat_operational') }}</option>
                            <option value="marketing">{{ __('gym_trans.expense_cat_marketing') }}</option>
                            <option value="equipment">{{ __('gym_trans.expense_cat_equipment') }}</option>
                            <option value="extra">{{ __('gym_trans.expense_cat_extra') }}</option>
                        </select>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- العنوان --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            {{ __('gym_trans.expense_title') }}
                        </label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                            wire:model.defer="title" placeholder="{{ __('gym_trans.expense_title_placeholder') }}">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- المبلغ --}}
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            {{ __('gym_trans.amount') }}
                        </label>
                        <input type="number" step="0.01" min="0"
                            class="form-control @error('amount') is-invalid @enderror" wire:model.defer="amount"
                            placeholder="{{ __('gym_trans.expense_amount_placeholder') }}">
                        @error('amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- طريقة الدفع --}}
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            {{ __('gym_trans.method') }}
                        </label>
                        <select class="form-select @error('method') is-invalid @enderror" wire:model.defer="method">
                            <option value="cash">{{ __('gym_trans.method_cash') }}</option>
                            <option value="card">{{ __('gym_trans.method_card') }}</option>
                            <option value="bank">{{ __('gym_trans.method_bank') }}</option>
                            <option value="online">{{ __('gym_trans.method_online') }}</option>
                        </select>
                        @error('method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- ملاحظات --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">
                            {{ __('gym_trans.notes') }}
                        </label>
                        <input type="text" class="form-control @error('notes') is-invalid @enderror"
                            wire:model.defer="notes" placeholder="{{ __('gym_trans.notes_optional') }}">
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- الأزرار --}}
                    <div class="col-12 d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4"
                            wire:click="cancelForm">
                            {{ __('gym_trans.cancel') }}
                        </button>
                        <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">
                            <i class="ri-check-line me-1"></i>
                            {{ __('gym_trans.save_expense') }}
                        </button>
                    </div>

                </form>
            </div>
        </div>
    @endif

    {{-- جدول المصروفات --}}
    <div class="card border-0 shadow-sm rounded-2">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <span class="fw-semibold">
                <i class="ri-wallet-3-line me-1"></i>
                {{ __('gym_trans.expenses_overview') }}
            </span>
            <span class="small opacity-75">
                {{ __('gym_trans.expenses_overview_hint') }}
            </span>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>{{ __('gym_trans.expense_date') }}</th>
                        <th>{{ __('gym_trans.expense_title') }}</th>
                        <th>{{ __('gym_trans.expense_category') }}</th>
                        <th>{{ __('gym_trans.amount') }}</th>
                        <th>{{ __('gym_trans.method') }}</th>
                        <th>{{ __('gym_trans.created_by') }}</th>
                        <th class="text-center">{{ __('gym_trans.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($expenses as $index => $e)
                        <tr>
                            <td>{{ $expenses->firstItem() + $index }}</td>
                            <td>{{ optional($e->expense_date)->format('Y-m-d') }}</td>
                            <td>{{ $e->title }}</td>
                            <td>
                                @switch($e->category)
                                    @case('fixed')
                                        <span class="badge bg-secondary">{{ __('gym_trans.expense_cat_fixed') }}</span>
                                    @break

                                    @case('marketing')
                                        <span class="badge bg-info">{{ __('gym_trans.expense_cat_marketing') }}</span>
                                    @break

                                    @case('equipment')
                                        <span
                                            class="badge bg-warning text-dark">{{ __('gym_trans.expense_cat_equipment') }}</span>
                                    @break

                                    @case('extra')
                                        <span class="badge bg-dark">{{ __('gym_trans.expense_cat_extra') }}</span>
                                    @break

                                    @default
                                        <span class="badge bg-primary">{{ __('gym_trans.expense_cat_operational') }}</span>
                                @endswitch
                            </td>
                            <td>{{ number_format($e->amount, 2) }}</td>
                            <td>
                                @switch($e->method)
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
                            <td>{{ $e->user?->name }}</td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                        wire:click="editExpense({{ $e->id }})">
                                        <i class="ri-edit-2-line"></i>
                                        {{ __('gym_trans.edit') }}
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                        onclick="confirmDeleteExpense({{ $e->id }})">
                                        <i class="ri-delete-bin-2-line"></i>
                                        {{ __('gym_trans.delete') }}
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="p-0"><x-irondesk.empty-state icon="money" title="{{ __('gym_trans.no_expenses_found') }}" /></td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $expenses->links('pagination::bootstrap-5') }}
        </div>

    </div>
    {{-- ✅ SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDeleteExpense(id) {
            Swal.fire({
                title: '{{ __('تحذير') }}',
                text: '⚠️ {{ __('هل أنت متأكد أنك تريد حذف هذا الإجراء لا يمكن التراجع عنه!') }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#16A34A',
                cancelButtonColor: '#F97316',
                confirmButtonText: '{{ __('نعم، احذفها') }}',
                cancelButtonText: '{{ __('إلغاء') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.emit('deleteConfirmed', id);
                    Swal.fire('{{ __('تم الحذف!') }}', '✅ {{ __('تم الحذف بنجاح.') }}', 'success');
                }
            });
        }
    </script>
