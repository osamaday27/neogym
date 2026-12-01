<div dir="rtl">

    {{-- ✅ تنبيهات --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-2 mb-3 shadow-sm">
            <i class="ri-check-double-line me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-2 mb-3 shadow-sm">
            <i class="ri-error-warning-line me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 📊 الإحصائيات --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-2 bg-gradient-primary text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="ri-shopping-cart-line fs-1 opacity-50"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1">{{ __('إجمالي المبيعات') }}</h6>
                            <h3 class="mb-0">{{ $totalSales }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-2 bg-gradient-success text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="ri-money-dollar-circle-line fs-1 opacity-50"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1">{{ __('إجمالي الإيرادات') }}</h6>
                            <h3 class="mb-0">{{ number_format($totalRevenue) }} {{ __('ج') }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-2 bg-gradient-info text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="ri-wallet-3-line fs-1 opacity-50"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1">{{ __('المدفوع') }}</h6>
                            <h3 class="mb-0">{{ number_format($totalPaid) }} {{ __('ج') }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-2 bg-gradient-warning text-white">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="ri-alarm-warning-line fs-1 opacity-50"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1">{{ __('المتبقي') }}</h6>
                            <h3 class="mb-0">{{ number_format($totalRemaining) }} {{ __('ج') }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 🔍 البحث والفلترة --}}
    <div class="card shadow-sm border-0 rounded-2 mb-3">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">🔍 {{ __('البحث') }}</label>
                    <input type="text" wire:model.debounce.500ms="search" 
                           class="form-control rounded-pill" 
                           placeholder="{{ __('ابحث بالاسم أو الهاتف...') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label">📌 {{ __('الحالة') }}</label>
                    <select wire:model="filterStatus" class="form-select rounded-pill">
                        <option value="all">{{ __('الكل') }}</option>
                        <option value="active">{{ __('نشط') }}</option>
                        <option value="stopped">{{ __('متوقف') }}</option>
                        <option value="frozen">{{ __('مجمد') }}</option>
                        <option value="cancelled">{{ __('ملغي') }}</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">💳 {{ __('حالة الدفع') }}</label>
                    <select wire:model="filterPaymentStatus" class="form-select rounded-pill">
                        <option value="all">{{ __('الكل') }}</option>
                        <option value="paid">{{ __('مدفوع') }}</option>
                        <option value="partial">{{ __('جزئي') }}</option>
                        <option value="unpaid">{{ __('غير مدفوع') }}</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">📅 {{ __('من تاريخ') }}</label>
                    <input type="date" wire:model="dateFrom" class="form-control rounded-pill">
                </div>

                <div class="col-md-2">
                    <label class="form-label">📅 {{ __('إلى تاريخ') }}</label>
                    <input type="date" wire:model="dateTo" class="form-control rounded-pill">
                </div>

                <div class="col-md-1 d-flex align-items-end">
                    <button wire:click="resetFilters" class="btn btn-secondary rounded-pill w-100">
                        <i class="ri-refresh-line"></i>
                    </button>
                </div>
            </div>

            <div class="mt-3 d-flex gap-2">
                <button wire:click="loadSales" class="btn btn-primary btn-sm rounded-pill">
                    <i class="ri-refresh-line me-1"></i> {{ __('تحديث') }}
                </button>
                <button wire:click="exportData('excel')" class="btn btn-success btn-sm rounded-pill">
                    <i class="ri-file-excel-line me-1"></i> {{ __('تصدير') }} Excel
                </button>
                <button wire:click="exportData('pdf')" class="btn btn-danger btn-sm rounded-pill">
                    <i class="ri-file-pdf-line me-1"></i> {{ __('تصدير') }} PDF
                </button>
            </div>
        </div>
    </div>

    {{-- 📋 الجدول --}}
    <div class="card shadow-sm border-0 rounded-2">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center rounded-top">
            <h5 class="mb-0"><i class="ri-settings-3-line me-2"></i> {{ __('إدارة بيع الخطط الخاصة') }}</h5>
            <span class="badge bg-white text-primary">{{ $sales->total() }} {{ __('اشتراك') }}</span>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-hover align-middle text-center mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>{{ __('العضو') }}</th>
                        <th>{{ __('الخطة') }}</th>
                        <th>{{ __('المدرب') }}</th>
                        <th>{{ __('الإجمالي') }}</th>
                        <th>{{ __('المدفوع') }}</th>
                        <th>{{ __('المتبقي') }}</th>
                        <th>{{ __('حالة الدفع') }}</th>
                        <th>{{ __('الحالة') }}</th>
                        <th>{{ __('التاريخ') }}</th>
                        <th>{{ __('خيارات') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $index => $sale)
                        <tr>
                            <td>{{ $sales->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center justify-content-center">
                                    <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2">
                                        <i class="ri-user-line text-primary"></i>
                                    </div>
                                    <div class="text-start">
                                        <div class="fw-bold">{{ $sale->member->full_name ?? '-' }}</div>
                                        <small class="text-muted">{{ $sale->member->phone ?? '' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info bg-opacity-10 text-info">
                                    {{ $sale->plan->name ?? '-' }}
                                </span>
                            </td>
                            <td>{{ $sale->trainer->name ?? '-' }}</td>
                            <td class="fw-bold">{{ number_format($sale->total, 2) }} {{ __('ج') }}</td>
                            <td class="text-success">{{ number_format($sale->paid_amount, 2) }} {{ __('ج') }}</td>
                            <td class="text-danger">{{ number_format($sale->remaining_amount, 2) }} {{ __('ج') }}</td>
                            <td>
                                <x-irondesk.status-badge :status="$sale->payment_status" />
                            </td>
                            <td>
                                <x-irondesk.status-badge :status="$sale->status === 'stopped' ? 'inactive' : $sale->status" />
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $sale->created_at->format('Y-m-d') }}
                                </small>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button wire:click="viewSale({{ $sale->id }})"
                                        class="btn btn-sm btn-info" 
                                        title="{{ __('عرض التفاصيل') }}">
                                        <i class="ri-eye-line"></i>
                                    </button>

                                    <button wire:click="editSale({{ $sale->id }})"
                                        class="btn btn-sm btn-primary" 
                                        title="{{ __('تعديل') }}">
                                        <i class="ri-edit-line"></i>
                                    </button>

                                    @if($sale->status == 'active')
                                        <button wire:click="toggleStatus({{ $sale->id }})"
                                            class="btn btn-sm btn-warning" 
                                            title="{{ __('إيقاف') }}">
                                            <i class="ri-pause-circle-line"></i>
                                        </button>

                                        <button wire:click="openFreezeModal({{ $sale->id }})"
                                            class="btn btn-sm btn-info" 
                                            title="{{ __('تجميد') }}">
                                            <i class="ri-snowflake-line"></i>
                                        </button>
                                    @elseif($sale->status == 'stopped')
                                        <button wire:click="toggleStatus({{ $sale->id }})"
                                            class="btn btn-sm btn-success" 
                                            title="{{ __('تشغيل') }}">
                                            <i class="ri-play-circle-line"></i>
                                        </button>
                                    @elseif($sale->status == 'frozen')
                                        <button wire:click="unfreezeSale({{ $sale->id }})"
                                            class="btn btn-sm btn-success" 
                                            title="{{ __('إلغاء التجميد') }}">
                                            <i class="ri-restart-line"></i>
                                        </button>
                                    @endif

                                    @if($sale->remaining_amount > 0 && $sale->status != 'cancelled')
                                        <button wire:click="openAddPaymentModal({{ $sale->id }})"
                                            class="btn btn-sm btn-success" 
                                            title="{{ __('إضافة دفعة') }}">
                                            <i class="ri-wallet-3-line"></i>
                                        </button>
                                    @endif

                                    <button wire:click="printInvoice({{ $sale->id }})"
                                        class="btn btn-sm btn-secondary" 
                                        title="{{ __('طباعة الفاتورة') }}">
                                        <i class="ri-printer-line"></i>
                                    </button>

                                    @if($sale->status != 'cancelled')
                                        <button wire:click="openCancelModal({{ $sale->id }})"
                                            class="btn btn-sm btn-danger" 
                                            title="{{ __('إلغاء الاشتراك') }}">
                                            <i class="ri-close-circle-line"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-muted py-5">
                                <i class="ri-inbox-line fs-1 d-block mb-2"></i>
                                {{ __('لا توجد بيانات حالياً') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sales->hasPages())
            <div class="card-footer bg-light">
                {{ $sales->links() }}
            </div>
        @endif
    </div>

    {{-- 👁️ مودال عرض التفاصيل --}}
    <div wire:ignore.self class="modal fade" id="detailsModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 rounded-2 shadow-lg">
                <div class="modal-header bg-info text-white rounded-top">
                    <h5 class="modal-title"><i class="ri-information-line me-2"></i> {{ __('تفاصيل الاشتراك') }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    @if ($selectedSale)
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="card bg-light border-0">
                                    <div class="card-body">
                                        <h6 class="text-primary mb-3"><i class="ri-user-line me-2"></i> {{ __('معلومات العضو') }}</h6>
                                        <p class="mb-2"><strong>{{ __('الاسم') }}:</strong> {{ $selectedSale->member->full_name ?? '-' }}</p>
                                        <p class="mb-2"><strong>{{ __('الهاتف') }}:</strong> {{ $selectedSale->member->phone ?? '-' }}</p>
                                        <p class="mb-0"><strong>{{ __('البريد') }}:</strong> {{ $selectedSale->member->email ?? '-' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card bg-light border-0">
                                    <div class="card-body">
                                        <h6 class="text-success mb-3"><i class="ri-file-list-3-line me-2"></i> {{ __('معلومات الخطة') }}</h6>
                                        <p class="mb-2"><strong>{{ __('اسم الخطة') }}:</strong> {{ $selectedSale->plan->name ?? '-' }}</p>
                                        <p class="mb-2"><strong>{{ __('المدرب') }}:</strong> {{ $selectedSale->trainer->name ?? '-' }}</p>
                                        <p class="mb-0"><strong>{{ __('المدة') }}:</strong> {{ $selectedSale->plan->duration ?? '-' }} {{ __('يوم') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="card bg-light border-0">
                                    <div class="card-body">
                                        <h6 class="text-warning mb-3"><i class="ri-money-dollar-circle-line me-2"></i> {{ __('المعلومات المالية') }}</h6>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <p class="mb-2"><strong>{{ __('الإجمالي') }}:</strong></p>
                                                <h4 class="text-primary">{{ number_format($selectedSale->total, 2) }} {{ __('ج') }}</h4>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="mb-2"><strong>{{ __('المدفوع') }}:</strong></p>
                                                <h4 class="text-success">{{ number_format($selectedSale->paid_amount, 2) }} {{ __('ج') }}</h4>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="mb-2"><strong>{{ __('المتبقي') }}:</strong></p>
                                                <h4 class="text-danger">{{ number_format($selectedSale->remaining_amount, 2) }} {{ __('ج') }}</h4>
                                            </div>
                                            <div class="col-md-3">
                                                <p class="mb-2"><strong>{{ __('الخصم') }}:</strong></p>
                                                <h4 class="text-info">{{ number_format($selectedSale->discount ?? 0, 2) }} {{ __('ج') }}</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if($payments && $payments->count() > 0)
                                <div class="col-12">
                                    <h6 class="text-secondary mb-3"><i class="ri-history-line me-2"></i> {{ __('سجل الدفعات') }}</h6>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>{{ __('التاريخ') }}</th>
                                                    <th>{{ __('المبلغ') }}</th>
                                                    <th>{{ __('الطريقة') }}</th>
                                                    <th>{{ __('ملاحظات') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($payments as $payment)
                                                    <tr>
                                                        <td>{{ $payment->payment_date->format('Y-m-d H:i') }}</td>
                                                        <td class="text-success fw-bold">{{ number_format($payment->amount, 2) }} {{ __('ج') }}</td>
                                                        <td>
                                                            @if($payment->payment_method == 'cash')
                                                                💵 {{ __('نقدي') }}
                                                            @elseif($payment->payment_method == 'visa')
                                                                💳 {{ __('بطاقة') }}
                                                            @else
                                                                🏦 {{ __('تحويل') }}
                                                            @endif
                                                        </td>
                                                        <td>{{ $payment->note ?? '-' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif

                            @if($selectedSale->notes)
                                <div class="col-12">
                                    <div class="alert alert-info">
                                        <strong><i class="ri-sticky-note-line me-2"></i> {{ __('ملاحظات') }}:</strong>
                                        <p class="mb-0 mt-2">{{ $selectedSale->notes }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="ri-loader-4-line fs-1 text-muted"></i>
                            <p class="text-muted mt-3">{{ __('جاري تحميل البيانات...') }}</p>
                        </div>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i> {{ __('إغلاق') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ✏️ مودال التعديل --}}
    <div wire:ignore.self class="modal fade" id="editModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-2 shadow-lg">
                <div class="modal-header bg-primary text-white rounded-top">
                    <h5 class="modal-title"><i class="ri-edit-line me-2"></i> {{ __('تعديل الاشتراك') }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    @if($editMode)
                        <div class="mb-3">
                            <label class="form-label fw-bold">{{ __('الخصم (جنيه)') }}</label>
                            <input type="number" wire:model="discount"
                                   class="form-control rounded-pill shadow-sm"
                                   placeholder="{{ __('أدخل قيمة الخصم') }}"
                                   step="0.01">
                            @error('discount')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">{{ __('ملاحظات') }}</label>
                            <textarea wire:model="notes"
                                      class="form-control rounded-2 shadow-sm"
                                      rows="4"
                                      placeholder="{{ __('أضف ملاحظات إضافية...') }}"></textarea>
                            @error('notes')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="ri-loader-4-line fs-1 text-muted"></i>
                            <p class="text-muted mt-3">{{ __('جاري تحميل البيانات...') }}</p>
                        </div>
                    @endif
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i> {{ __('إلغاء') }}
                    </button>
                    @if($editMode)
                        <button type="button" wire:click="updateSale" class="btn btn-primary rounded-pill">
                            <i class="ri-save-line me-1"></i> {{ __('حفظ التعديلات') }}
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- 💰 مودال الدفع --}}
    <div wire:ignore.self class="modal fade" id="addPaymentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-2 shadow-lg">
                <div class="modal-header bg-success text-white rounded-top">
                    <h5 class="modal-title"><i class="ri-wallet-3-line me-2"></i> {{ __('إضافة دفعة جديدة') }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    @if ($selectedSale)
                        <div class="alert alert-info border-0 rounded-2 mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><i class="ri-user-line me-1"></i> {{ $selectedSale->member->full_name ?? '-' }}</strong>
                                </div>
                                <div class="text-end">
                                    <small class="d-block">{{ __('المتبقي') }}</small>
                                    <h5 class="mb-0 text-danger">{{ number_format($selectedSale->remaining_amount, 2) }} {{ __('ج') }}</h5>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ __('قيمة الدفعة') }} <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">💵</span>
                            <input type="number" 
                                   wire:model="payment_amount" 
                                   class="form-control"
                                   placeholder="{{ __('ادخل المبلغ') }}"
                                   step="0.01"
                                   max="{{ $selectedSale->remaining_amount ?? 0 }}">
                            <span class="input-group-text bg-light">{{ __('جنيه') }}</span>
                        </div>
                        @error('payment_amount')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                        @if($selectedSale && $payment_amount)
                            <small class="text-muted d-block mt-1">
                                {{ __('المتبقي بعد الدفع') }}: {{ number_format($selectedSale->remaining_amount - $payment_amount, 2) }} {{ __('ج') }}
                            </small>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ __('طريقة الدفع') }} <span class="text-danger">*</span></label>
                        <div class="row g-2">
                            <div class="col-4">
                                <input type="radio" class="btn-check" id="cash" wire:model="payment_method" value="cash" checked>
                                <label class="btn btn-outline-primary w-100 rounded-pill" for="cash">
                                    💵 {{ __('نقدي') }}
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" id="visa" wire:model="payment_method" value="visa">
                                <label class="btn btn-outline-primary w-100 rounded-pill" for="visa">
                                    💳 {{ __('بطاقة') }}
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" id="transfer" wire:model="payment_method" value="transfer">
                                <label class="btn btn-outline-primary w-100 rounded-pill" for="transfer">
                                    🏦 {{ __('تحويل') }}
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ __('ملاحظات') }}</label>
                        <textarea wire:model="payment_note" 
                                  class="form-control rounded-2" 
                                  rows="2"
                                  placeholder="{{ __('ملاحظات اختيارية...') }}"></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i> {{ __('إلغاء') }}
                    </button>
                    <button type="button" wire:click="addPayment" class="btn btn-success rounded-pill">
                        <i class="ri-check-double-line me-1"></i> {{ __('تسجيل الدفعة') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ❄️ مودال التجميد --}}
    <div wire:ignore.self class="modal fade" id="freezeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-2 shadow-lg">
                <div class="modal-header bg-info text-white rounded-top">
                    <h5 class="modal-title"><i class="ri-snowflake-line me-2"></i> {{ __('تجميد الاشتراك') }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    @if($selectedSale)
                        <div class="alert alert-warning border-0 rounded-2 mb-3">
                            <i class="ri-information-line me-2"></i>
                            {{ __('سيتم تجميد اشتراك') }}: <strong>{{ $selectedSale->member->full_name ?? '-' }}</strong>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ __('مدة التجميد (أيام)') }} <span class="text-danger">*</span></label>
                        <input type="number" 
                               wire:model="freeze_days" 
                               class="form-control rounded-pill"
                               placeholder="{{ __('أدخل عدد الأيام (1-90)') }}"
                               min="1"
                               max="90">
                        @error('freeze_days')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ __('سبب التجميد') }} <span class="text-danger">*</span></label>
                        <textarea wire:model="freeze_reason" 
                                  class="form-control rounded-2" 
                                  rows="3"
                                  placeholder="{{ __('أدخل سبب التجميد...') }}"></textarea>
                        @error('freeze_reason')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">
                        <i class="ri-close-line me-1"></i> {{ __('إلغاء') }}
                    </button>
                    <button type="button" wire:click="freezeSale" class="btn btn-info rounded-pill">
                        <i class="ri-snowflake-line me-1"></i> {{ __('تجميد الآن') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ❌ مودال الإلغاء --}}
    <div wire:ignore.self class="modal fade" id="cancelModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-2 shadow-lg">
                <div class="modal-header bg-danger text-white rounded-top">
                    <h5 class="modal-title"><i class="ri-close-circle-line me-2"></i> {{ __('إلغاء الاشتراك') }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    @if($selectedSale)
                        <div class="alert alert-danger border-0 rounded-2 mb-3">
                            <i class="ri-alarm-warning-line me-2"></i>
                            <strong>{{ __('تحذير!') }}</strong> {{ __('سيتم إلغاء اشتراك') }}: <strong>{{ $selectedSale->member->full_name ?? '-' }}</strong>
                            <br>
                            <small>{{ __('هذا الإجراء لا يمكن التراجع عنه!') }}</small>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ __('سبب الإلغاء') }} <span class="text-danger">*</span></label>
                        <textarea wire:model="cancellation_reason" 
                                  class="form-control rounded-2" 
                                  rows="4"
                                  placeholder="{{ __('يرجى تحديد سبب إلغاء الاشتراك...') }}"></textarea>
                        @error('cancellation_reason')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">
                        <i class="ri-arrow-go-back-line me-1"></i> {{ __('تراجع') }}
                    </button>
                    <button type="button" wire:click="cancelSale" class="btn btn-danger rounded-pill">
                        <i class="ri-close-circle-line me-1"></i> {{ __('تأكيد الإلغاء') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ✅ سكربتات --}}
<script>
    // {{ __('مودال التفاصيل') }}
    window.addEventListener('show-details-modal', event => {
        setTimeout(() => {
            const modalElement = document.getElementById('detailsModal');
            if (modalElement) {
                const modal = new bootstrap.Modal(modalElement, {
                    backdrop: 'static',
                    keyboard: false
                });
                modal.show();
            } else {
                console.error('detailsModal not found');
            }
        }, 150);
    });

    // {{ __('مودال التعديل') }}
    window.addEventListener('show-edit-modal', event => {
        setTimeout(() => {
            const modalElement = document.getElementById('editModal');
            if (modalElement) {
                const modal = new bootstrap.Modal(modalElement, {
                    backdrop: 'static',
                    keyboard: false
                });
                modal.show();
            } else {
                console.error('editModal not found');
            }
        }, 150);
    });

    window.addEventListener('hide-edit-modal', event => {
        const modalElement = document.getElementById('editModal');
        if (modalElement) {
            const modal = bootstrap.Modal.getInstance(modalElement);
            if (modal) {
                modal.hide();
            }
        }
    });

    // {{ __('مودال الدفع') }}
    window.addEventListener('show-payment-modal', () => {
        new bootstrap.Modal(document.getElementById('addPaymentModal')).show();
    });

    window.addEventListener('hide-payment-modal', () => {
        const modal = bootstrap.Modal.getInstance(document.getElementById('addPaymentModal'));
        if (modal) modal.hide();
    });

    // {{ __('مودال التجميد') }}
    window.addEventListener('show-freeze-modal', () => {
        new bootstrap.Modal(document.getElementById('freezeModal')).show();
    });

    window.addEventListener('hide-freeze-modal', () => {
        const modal = bootstrap.Modal.getInstance(document.getElementById('freezeModal'));
        if (modal) modal.hide();
    });

    // {{ __('مودال الإلغاء') }}
    window.addEventListener('show-cancel-modal', () => {
        new bootstrap.Modal(document.getElementById('cancelModal')).show();
    });

    window.addEventListener('hide-cancel-modal', () => {
        const modal = bootstrap.Modal.getInstance(document.getElementById('cancelModal'));
        if (modal) modal.hide();
    });

    // {{ __('التنبيهات') }}
    window.addEventListener('show-toast', e => {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: e.detail.type,
            title: e.detail.message,
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true
        });
    });

    // {{ __('فتح نافذة جديدة') }}
    window.addEventListener('open-new-window', e => {
        if (e.detail.url) {
            window.open(e.detail.url, '_blank', 'width=800,height=600');
        }
    });

    // {{ __('تأكيد الحذف') }}
    window.confirmDelete = (id) => {
        Swal.fire({
            title: '{{ __('هل أنت متأكد؟') }}',
            text: "{{ __('لن تتمكن من التراجع عن هذا الإجراء!') }}",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: '{{ __('نعم، احذف!') }}',
            cancelButtonText: '{{ __('إلغاء') }}'
        }).then((result) => {
            if (result.isConfirmed) {
                @this.call('deleteSale', id);
            }
        });
    };
</script>

<style>
    .btn-group .btn {
        border-radius: 8px !important;
        margin: 0 2px;
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .btn-group .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }

    .table td, .table th {
        vertical-align: middle !important;
        padding: 12px 8px;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
        transition: background-color 0.2s ease;
    }

    .modal-content {
        border-radius: 1.5rem !important;
        overflow: hidden;
    }

    .bg-gradient-primary {
        background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
    }

    .bg-gradient-success {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }

    .bg-gradient-info {
        background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    }

    .bg-gradient-warning {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    }

    .avatar-sm {
        width: 40px;
        height: 40px;
    }

    .badge {
        padding: 6px 12px;
        font-weight: 500;
    }

 

    .form-control:focus, .form-select:focus {
        border-color: #F97316;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .btn-check:checked + .btn-outline-primary {
        background-color: #F97316;
        border-color: #F97316;
    }

    @media print {
        .btn-group, .card-header button {
            display: none;
        }
    }

    .alert {
        animation: slideIn 0.3s ease-out;
    }

 
</style>
