<div dir="rtl">

    {{-- ✅ تنبيهات --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 mb-3 shadow-sm">
            <div class="d-flex align-items-center">
                <i class="ri-check-double-line fs-5 me-2"></i>
                <div><strong>تم!</strong> {{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 📊 كروت إحصائيات --}}
    <div class="row g-3 mb-3">
        <div class="col-md-3 col-6">
            <div class="card border-0 rounded-4 shadow-sm" style="background:#e3f2fd;">
                <div class="card-body d-flex justify-content-between align-items-center p-3">
                    <div>
                        <h4 class="fw-bold text-primary mb-0">{{ \App\Models\Gym\Trainer::count() }}</h4>
                        <small class="text-muted">إجمالي المدربين</small>
                    </div>
                    <i class="ri-user-star-line fs-3 text-primary opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 rounded-4 shadow-sm" style="background:#e8f5e9;">
                <div class="card-body d-flex justify-content-between align-items-center p-3">
                    <div>
                        <h4 class="fw-bold text-success mb-0">
                            {{ \App\Models\Gym\Trainer::where('status', 'active')->count() }}</h4>
                        <small class="text-muted">نشط</small>
                    </div>
                    <i class="ri-checkbox-circle-line fs-3 text-success opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 rounded-4 shadow-sm" style="background:#fff3e0;">
                <div class="card-body d-flex justify-content-between align-items-center p-3">
                    <div>
                        <h4 class="fw-bold text-warning mb-0">
                            {{ \App\Models\Gym\Trainer::where('status', 'vacation')->count() }}</h4>
                        <small class="text-muted">في إجازة</small>
                    </div>
                    <i class="ri-time-line fs-3 text-warning opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card border-0 rounded-4 shadow-sm" style="background:#fce4ec;">
                <div class="card-body d-flex justify-content-between align-items-center p-3">
                    <div>
                        <h4 class="fw-bold text-danger mb-0">
                            {{ \App\Models\Gym\Trainer::where('status', 'inactive')->count() }}</h4>
                        <small class="text-muted">غير نشط</small>
                    </div>
                    <i class="ri-user-unfollow-line fs-3 text-danger opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- 🧭 التبويبات --}}
    <ul class="nav nav-pills bg-white rounded-3 p-1 shadow-sm mb-3" role="tablist">
        <li class="nav-item flex-fill">
            <button class="nav-link w-100 {{ $activeTab === 'list' ? 'active' : '' }}" wire:click="setTab('list')">
                <i class="ri-list-check me-1"></i> قائمة المدربين
            </button>
        </li>
        <li class="nav-item flex-fill">
            <button class="nav-link w-100 {{ $activeTab === 'form' ? 'active' : '' }}" wire:click="setTab('form')">
                <i class="ri-user-add-line me-1"></i> إضافة / تعديل مدرب
            </button>
        </li>
        @if ($activeTab === 'details' && $viewTrainer)
            <li class="nav-item flex-fill">
                <button class="nav-link active w-100">
                    <i class="ri-eye-line me-1"></i> تفاصيل المدرب
                </button>
            </li>
        @endif
    </ul>

    {{-- 🧾 المحتوى --}}
    <div class="tab-content">
        {{-- 📋 قائمة المدربين --}}
        @if ($activeTab === 'list')
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-2">
                    <div class="d-flex gap-2 align-items-center">
                        <i class="ri-user-star-line text-primary fs-5"></i>
                        <h6 class="fw-bold mb-0 text-dark">سجلات المدربين</h6>
                    </div>
                    <div class="d-flex gap-2">
                        <select wire:model.live="statusFilter" class="form-select form-select-sm">
                            <option value="">كل الحالات</option>
                            <option value="active">نشط</option>
                            <option value="inactive">غير نشط</option>
                            <option value="vacation">في إجازة</option>
                        </select>
                        <input type="text" wire:model.live.debounce.300ms="search"
                            placeholder="ابحث بالاسم أو الهاتف..." class="form-control form-control-sm">
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size:0.9rem;">
                            <thead style="background:#f5f5f5;">
                                <tr>
                                    <th class="px-3">#</th>
                                    <th>الصورة</th>
                                    <th>الاسم</th>
                                    <th>التخصص</th>
                                    <th>الخبرة</th>
                                    <th>الفرع</th>
                                    <th>الحالة</th>
                                    <th class="text-center">إجراءات</th>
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
                                        <td>{{ $t->experience_years ?? 0 }} سنة</td>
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
                                                    onclick="confirm('هل أنت متأكد من الحذف؟')||event.stopImmediatePropagation()"
                                                    class="btn btn-outline-danger"><i
                                                        class="ri-delete-bin-line"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-3 text-muted">
                                            <i class="ri-user-unfollow-line fs-3 d-block mb-2"></i>
                                            لا يوجد مدربين مسجلين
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
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header text-white" style="background:linear-gradient(135deg,#5e72e4 0%,#825ee4 100%);">
                    <h6 class="mb-0 fw-bold">
                        <i class="ri-user-add-line me-1"></i>
                        {{ $selected_id ? 'تعديل بيانات المدرب' : 'إضافة مدرب جديد' }}
                    </h6>
                </div>
                <div class="card-body">
                    <form wire:submit.prevent="save" class="row g-3">

                        {{-- الصورة --}}
                        <div class="col-12 text-center">
                            <label class="form-label fw-semibold mb-2">الصورة الشخصية</label><br>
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
                            <label class="form-label">الاسم الأول</label>
                            <input type="text" wire:model="first_name" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">الاسم الأخير</label>
                            <input type="text" wire:model="last_name" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">الجنس</label>
                            <select wire:model="gender" class="form-select form-select-sm">
                                <option value="">اختر</option>
                                <option value="male">ذكر</option>
                                <option value="female">أنثى</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">تاريخ الميلاد</label>
                            <input type="date" wire:model="birthdate" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">الهاتف</label>
                            <input type="text" wire:model="phone" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">البريد الإلكتروني</label>
                            <input type="email" wire:model="email" class="form-control form-control-sm">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">التخصص</label>
                            <input type="text" wire:model="specialization" class="form-control form-control-sm">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">سنوات الخبرة</label>
                            <input type="number" wire:model="experience_years" class="form-control form-control-sm">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">الراتب الأساسي</label>
                            <input type="number" wire:model="salary" class="form-control form-control-sm"
                                step="0.01">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">نسبة العمولة %</label>
                            <input type="number" wire:model="commission_rate" class="form-control form-control-sm"
                                step="0.01">
                        </div>

                        <div class="col-12">
                            <label class="form-label">نبذة عن المدرب</label>
                            <textarea wire:model="bio" class="form-control form-control-sm" rows="2"></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">الفرع</label>
                            <select wire:model="branch_id" class="form-select form-select-sm">
                                <option value="">اختر الفرع</option>
                                @foreach ($branches as $b)
                                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">الحالة</label>
                            <select wire:model="status" class="form-select form-select-sm">
                                <option value="active">نشط</option>
                                <option value="inactive">غير نشط</option>
                                <option value="vacation">في إجازة</option>
                            </select>
                        </div>

                        <div class="col-12 text-end border-top pt-3">
                            <button type="submit" class="btn btn-success btn-sm px-4 rounded-pill">
                                <i class="ri-save-line me-1"></i> حفظ
                            </button>
                            <button type="button" class="btn btn-light btn-sm px-4 rounded-pill"
                                wire:click="setTab('list')">
                                <i class="ri-close-line me-1"></i> إلغاء
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- 👁️ عرض التفاصيل --}}
        @if ($activeTab === 'details' && $viewTrainer)
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header text-white d-flex justify-content-between align-items-center"
                    style="background:linear-gradient(135deg,#11cdef 0%,#1171ef 100%);">
                    <h6 class="mb-0 fw-bold"><i class="ri-eye-line me-1"></i>تفاصيل المدرب</h6>
                    <button wire:click="setTab('list')" class="btn btn-sm btn-light rounded-pill">
                        <i class="ri-close-line"></i> إغلاق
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
                                <div class="col-md-4"><small class="text-muted">الهاتف:</small> <br>
                                    {{ $viewTrainer->phone }}</div>
                                <div class="col-md-4"><small class="text-muted">البريد:</small> <br>
                                    {{ $viewTrainer->email }}</div>
                                <div class="col-md-4"><small class="text-muted">الفرع:</small> <br>
                                    {{ $viewTrainer->branch->name ?? '-' }}</div>
                                <div class="col-md-4"><small class="text-muted">الراتب:</small> <br>
                                    {{ number_format($viewTrainer->salary, 2) }} ج.م</div>
                                <div class="col-md-4"><small class="text-muted">العمولة:</small> <br>
                                    {{ $viewTrainer->commission_rate }}%</div>
                                <div class="col-md-4"><small class="text-muted">الخبرة:</small> <br>
                                    {{ $viewTrainer->experience_years }} سنة</div>
                                <div class="col-12 mt-2">
                                    <small class="text-muted d-block">نبذة:</small>
                                    <p class="mb-0">{{ $viewTrainer->bio ?? 'لا توجد نبذة' }}</p>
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
        background: linear-gradient(135deg, #5e72e4 0%, #825ee4 100%);
        color: #fff;
    }

    .nav-pills .nav-link:hover:not(.active) {
        background: #f5f5f5;
    }

    .table tbody tr:hover {
        background: #fafafa;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #5e72e4;
        box-shadow: 0 0 0 0.1rem rgba(94, 114, 228, 0.25);
    }
</style>
