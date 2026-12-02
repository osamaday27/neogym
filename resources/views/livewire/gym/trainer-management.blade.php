<div dir="rtl">

    {{-- ✅ تنبيهات --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-2 mb-3 shadow-sm">
            <div class="d-flex align-items-center">
                <i class="ri-check-double-line fs-5 me-2"></i>
                <div><strong>{{ __('تم!') }}</strong> {{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 📊 كروت إحصائيات --}}
    <div class="row g-3 mb-3">
        <div class="col-md-3 col-6">
            <div class="card border-0 rounded-2 shadow-sm" style="background: var(--id-primary-50);">
                <div class="card-body d-flex justify-content-between align-items-center p-3">
                    <div>
                        <h4 class="fw-bold text-primary mb-0">{{ \App\Models\Gym\Trainer::count() }}</h4>
                        <small class="text-muted">{{ __('إجمالي المدربين') }}</small>
                    </div>
                    <i class="ri-user-star-line fs-3 text-primary opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 rounded-2 shadow-sm" style="background:#DCFCE7;">
                <div class="card-body d-flex justify-content-between align-items-center p-3">
                    <div>
                        <h4 class="fw-bold text-success mb-0">
                            {{ \App\Models\Gym\Trainer::where('status', 'active')->count() }}</h4>
                        <small class="text-muted">{{ __('نشط') }}</small>
                    </div>
                    <i class="ri-checkbox-circle-line fs-3 text-success opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 rounded-2 shadow-sm" style="background: var(--id-primary-50);">
                <div class="card-body d-flex justify-content-between align-items-center p-3">
                    <div>
                        <h4 class="fw-bold text-warning mb-0">
                            {{ \App\Models\Gym\Trainer::where('status', 'vacation')->count() }}</h4>
                        <small class="text-muted">{{ __('في إجازة') }}</small>
                    </div>
                    <i class="ri-time-line fs-3 text-warning opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 rounded-2 shadow-sm" style="background: var(--id-danger-bg);">
                <div class="card-body d-flex justify-content-between align-items-center p-3">
                    <div>
                        <h4 class="fw-bold text-danger mb-0">
                            {{ \App\Models\Gym\Trainer::where('status', 'inactive')->count() }}</h4>
                        <small class="text-muted">{{ __('غير نشط') }}</small>
                    </div>
                    <i class="ri-user-unfollow-line fs-3 text-danger opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- 🧭 التبويبات --}}
    <ul class="nav nav-pills bg-white rounded-2 p-1 shadow-sm mb-3" role="tablist">
        <li class="nav-item flex-fill">
            <button class="nav-link w-100 {{ $activeTab === 'list' ? 'active' : '' }}" wire:click="setTab('list')">
                <i class="ri-list-check me-1"></i> {{ __('قائمة المدربين') }}
            </button>
        </li>
        <li class="nav-item flex-fill">
            <button class="nav-link w-100 {{ $activeTab === 'form' ? 'active' : '' }}" wire:click="setTab('form')">
                <i class="ri-user-add-line me-1"></i> {{ __('إضافة / تعديل مدرب') }}
            </button>
        </li>
        @if ($activeTab === 'details' && $viewTrainer)
            <li class="nav-item flex-fill">
                <button class="nav-link active w-100">
                    <i class="ri-eye-line me-1"></i> {{ __('تفاصيل المدرب') }}
                </button>
            </li>
        @endif
    </ul>

    {{-- 🧾 المحتوى --}}
    <div class="tab-content">
        {{-- 📋 قائمة المدربين --}}
        @if ($activeTab === 'list')
            <div class="card border-0 shadow-sm rounded-2">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-2">
                    <div class="d-flex gap-2 align-items-center">
                        <i class="ri-user-star-line text-primary fs-5"></i>
                        <h6 class="fw-bold mb-0 text-dark">{{ __('سجلات المدربين') }}</h6>
                    </div>
                    <div class="d-flex gap-2">
                        <select wire:model.live="statusFilter" class="form-select form-select-sm">
                            <option value="">{{ __('كل الحالات') }}</option>
                            <option value="active">{{ __('نشط') }}</option>
                            <option value="inactive">{{ __('غير نشط') }}</option>
                            <option value="vacation">{{ __('في إجازة') }}</option>
                        </select>
                        <input type="text" wire:model.live.debounce.300ms="search"
                            placeholder="{{ __('ابحث بالاسم أو الهاتف...') }}" class="form-control form-control-sm">
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size:0.9rem;">
                            <thead style="background:var(--id-surface-2);">
                                <tr>
                                    <th class="px-3">#</th>
                                    <th>{{ __('الصورة') }}</th>
                                    <th>{{ __('الاسم') }}</th>
                                    <th>{{ __('التخصص') }}</th>
                                    <th>{{ __('الخبرة') }}</th>
                                    <th>{{ __('الفرع') }}</th>
                                    <th>{{ __('الحالة') }}</th>
                                    <th class="text-center">{{ __('إجراءات') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($trainers as $t)
                                    <tr>
                                        <td class="px-3 text-muted">{{ $t->id }}</td>
                                        <td>
                                            <img src="{{ $t->photo ? asset($t->photo) : asset('images/default-user.png') }}"
                                                width="45" height="45" class="rounded-circle border"
                                                style="object-fit:cover;">
                                        </td>
                                        <td>
                                            <strong>{{ $t->first_name }} {{ $t->last_name }}</strong><br>
                                            <small class="text-muted">{{ $t->phone ?? '-' }}</small>
                                        </td>
                                        <td>{{ $t->specialization ?? '-' }}</td>
                                        <td>{{ $t->experience_years ?? 0 }} {{ __('سنة') }}</td>
                                        <td>{{ $t->branch->name ?? '-' }}</td>
                                        <td>
                                            <span
                                                class="badge rounded-pill 
                                        @if ($t->status == 'active') bg-success 
                                        @elseif($t->status == 'inactive') bg-secondary 
                                        @else bg-warning @endif">
                                                {{ __('gym_trans.' . $t->status) ?? $t->status }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm">
                                                <button wire:click="viewDetails({{ $t->id }})"
                                                    class="btn btn-outline-info"><i class="ri-eye-line"></i></button>
                                                <button wire:click="edit({{ $t->id }})"
                                                    class="btn btn-outline-primary"><i
                                                        class="ri-edit-line"></i></button>
                                                <button wire:click="delete({{ $t->id }})"
                                                    onclick="confirm('{{ __('هل أنت متأكد من الحذف؟') }}')||event.stopImmediatePropagation()"
                                                    class="btn btn-outline-danger"><i
                                                        class="ri-delete-bin-line"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-3 text-muted">
                                            <i class="ri-user-unfollow-line fs-3 d-block mb-2"></i>
                                            {{ __('لا يوجد مدربين مسجلين') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 py-2">
                    {{ $trainers->links() }}
                </div>
            </div>
        @endif

        {{-- ➕ نموذج الإضافة / التعديل --}}
        @if ($activeTab === 'form')
            <div class="card border-0 shadow-sm rounded-2">
                <div class="card-header text-white" style="background:linear-gradient(135deg,#F97316 0%,#EA580C 100%);">
                    <h6 class="mb-0 fw-bold">
                        <i class="ri-user-add-line me-1"></i>
                        {{ $selected_id ? __('تعديل بيانات المدرب') : __('إضافة مدرب جديد') }}
                    </h6>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="save" class="row g-3">

                        {{-- الصورة --}}
                        <div class="col-12 text-center">
                            <label class="form-label fw-semibold mb-2">{{ __('الصورة الشخصية') }}</label><br>
                            @if ($photo)
                                <img src="{{ is_object($photo) ? $photo->temporaryUrl() : asset($photo) }}"
                                    width="100" height="100" class="rounded-circle border mb-2"
                                    style="object-fit:cover;">
                            @else
                                <img src="{{ asset('images/default-user.png') }}" width="100" height="100"
                                    class="rounded-circle border mb-2">
                            @endif
                            <input type="file" wire:model="photo" class="form-control form-control-sm mx-auto"
                                style="max-width:250px;">
                        </div>

                        {{-- البيانات --}}
                        <div class="col-md-4">
                            <label class="form-label">{{ __('الاسم الأول') }}</label>
                            <input type="text" wire:model="first_name" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('الاسم الأخير') }}</label>
                            <input type="text" wire:model="last_name" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('الجنس') }}</label>
                            <select wire:model="gender" class="form-select form-select-sm">
                                <option value="">{{ __('اختر') }}</option>
                                <option value="male">{{ __('ذكر') }}</option>
                                <option value="female">{{ __('أنثى') }}</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">{{ __('تاريخ الميلاد') }}</label>
                            <input type="date" wire:model="birthdate" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('الهاتف') }}</label>
                            <input type="text" wire:model="phone" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('البريد الإلكتروني') }}</label>
                            <input type="email" wire:model="email" class="form-control form-control-sm">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('التخصص') }}</label>
                            <input type="text" wire:model="specialization" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('سنوات الخبرة') }}</label>
                            <input type="number" wire:model="experience_years" class="form-control form-control-sm">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('الراتب الأساسي') }}</label>
                            <input type="number" wire:model="salary" class="form-control form-control-sm"
                                step="0.01">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('نسبة العمولة %') }}</label>
                            <input type="number" wire:model="commission_rate" class="form-control form-control-sm"
                                step="0.01">
                        </div>

                        <div class="col-12">
                            <label class="form-label">{{ __('نبذة عن المدرب') }}</label>
                            <textarea wire:model="bio" class="form-control form-control-sm" rows="2"></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('الفرع') }}</label>
                            <select wire:model="branch_id" class="form-select form-select-sm">
                                <option value="">{{ __('اختر الفرع') }}</option>
                                @foreach ($branches as $b)
                                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">{{ __('الحالة') }}</label>
                            <select wire:model="status" class="form-select form-select-sm">
                                <option value="active">{{ __('نشط') }}</option>
                                <option value="inactive">{{ __('غير نشط') }}</option>
                                <option value="vacation">{{ __('في إجازة') }}</option>
                            </select>
                        </div>

                        <div class="col-12 text-end border-top pt-3">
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

        {{-- 👁️ عرض التفاصيل --}}
        @if ($activeTab === 'details' && $viewTrainer)
            <div class="card border-0 shadow-sm rounded-2">
                <div class="card-header text-white d-flex justify-content-between align-items-center"
                    style="background:linear-gradient(135deg,#F97316 0%,#1E293B 100%);">
                    <h6 class="mb-0 fw-bold"><i class="ri-eye-line me-1"></i>{{ __('تفاصيل المدرب') }}</h6>
                    <button wire:click="setTab('list')" class="btn btn-sm btn-light rounded-pill">
                        <i class="ri-close-line"></i> {{ __('إغلاق') }}
                    </button>
                </div>
                <div class="card-body">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-3 text-center">
                            <img src="{{ $viewTrainer->photo ? asset($viewTrainer->photo) : asset('images/default-user.png') }}"
                                width="120" height="120" class="rounded-circle border mb-2"
                                style="object-fit:cover;">
                            <h6 class="fw-bold mb-0">{{ $viewTrainer->first_name }} {{ $viewTrainer->last_name }}
                            </h6>
                            <small class="text-muted d-block">{{ $viewTrainer->specialization }}</small>
                            <x-irondesk.status-badge class="mt-2" :status="$viewTrainer->status" />
                        </div>
                        <div class="col-md-9">
                            <div class="row g-2">
                                <div class="col-md-4"><small class="text-muted">{{ __('الهاتف') }}:</small> <br>
                                    {{ $viewTrainer->phone }}</div>
                                <div class="col-md-4"><small class="text-muted">{{ __('البريد') }}:</small> <br>
                                    {{ $viewTrainer->email }}</div>
                                <div class="col-md-4"><small class="text-muted">{{ __('الفرع') }}:</small> <br>
                                    {{ $viewTrainer->branch->name ?? '-' }}</div>
                                <div class="col-md-4"><small class="text-muted">{{ __('الراتب') }}:</small> <br>
                                    {{ number_format($viewTrainer->salary, 2) }} {{ __('ج.م') }}</div>
                                <div class="col-md-4"><small class="text-muted">{{ __('العمولة') }}:</small> <br>
                                    {{ $viewTrainer->commission_rate }}%</div>
                                <div class="col-md-4"><small class="text-muted">{{ __('الخبرة') }}:</small> <br>
                                    {{ $viewTrainer->experience_years }} {{ __('سنة') }}</div>
                                <div class="col-12 mt-2">
                                    <small class="text-muted d-block">{{ __('نبذة') }}:</small>
                                    <p class="mb-0">{{ $viewTrainer->bio ?? __('لا توجد نبذة') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<style>
    .nav-pills .nav-link.active {
        background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);
        color: #fff;
    }

    .nav-pills .nav-link:hover:not(.active) {
        background: var(--id-surface-2);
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
