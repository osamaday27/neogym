<div dir="rtl">

    <div class="card shadow-sm border-0 rounded-2">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4"><i class="ri-gift-line text-primary"></i> {{ __('إدارة العروض') }}</h5>

            {{-- ✅ الفورم --}}
            <form wire:submit.prevent="save" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">{{ __('اسم العرض') }}</label>
                    <input type="text" wire:model="name" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">{{ __('النوع') }}</label>
                    <select wire:model="type" class="form-select">
                        <option value="fixed">{{ __('قيمة ثابتة') }}</option>
                        <option value="percentage">{{ __('نسبة مئوية') }}</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">{{ __('القيمة') }}</label>
                    <input type="number" wire:model="value" step="0.01" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">{{ __('تاريخ البداية') }}</label>
                    <input type="date" wire:model="start_date" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">{{ __('تاريخ النهاية') }}</label>
                    <input type="date" wire:model="end_date" class="form-control">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">{{ __('الحالة') }}</label>
                    <select wire:model="status" class="form-select">
                        <option value="active">{{ __('نشط') }}</option>
                        <option value="inactive">{{ __('متوقف') }}</option>
                        <option value="expired">{{ __('منتهي') }}</option>
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-bold">{{ __('الوصف') }}</label>
                    <textarea wire:model="description" rows="2" class="form-control"></textarea>
                </div>
                <div class="col-12 text-end mt-3">
                    <button class="btn btn-success px-4"><i class="ri-save-3-line me-1"></i> {{ __('حفظ') }}</button>
                </div>
            </form>

            {{-- 📋 جدول العروض --}}
            <div class="table-responsive mt-4">
                <table class="table table-bordered align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>{{ __('الاسم') }}</th>
                            <th>{{ __('النوع') }}</th>
                            <th>{{ __('القيمة') }}</th>
                            <th>{{ __('من') }}</th>
                            <th>{{ __('إلى') }}</th>
                            <th>{{ __('الحالة') }}</th>
                            <th>{{ __('إجراءات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($offers as $offer)
                            <tr>
                                <td>{{ $offer->id }}</td>
                                <td>{{ $offer->name }}</td>
                                <td>{{ $offer->type == 'percentage' ? __('نسبة') : __('قيمة') }}</td>
                                <td>{{ $offer->value }}</td>
                                <td>{{ $offer->start_date }}</td>
                                <td>{{ $offer->end_date }}</td>
                                <td>
                                    <x-irondesk.status-badge :status="$offer->status" />
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-primary" wire:click="edit({{ $offer->id }})"><i class="ri-edit-2-line"></i></button>
                                    <button class="btn btn-sm btn-danger" wire:click="delete({{ $offer->id }})"><i class="ri-delete-bin-line"></i></button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="p-0"><x-irondesk.empty-state icon="ri-price-tag-3-line" title="{{ __('لا توجد عروض') }}" /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
