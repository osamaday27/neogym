<div dir="rtl">

    {{-- ✅ التنبيهات --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 mb-3" style="background: #d1f4e0;">
            <div class="d-flex align-items-center">
                <i class="ri-check-double-line fs-5 me-2" style="color: #28a745;"></i>
                <div style="color: #155724;">
                    <strong>تم!</strong> {{ session('success') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 rounded-3 mb-3">
            <div class="d-flex align-items-center">
                <i class="ri-error-warning-line fs-5 me-2"></i>
                <div>
                    <strong>خطأ!</strong> {{ session('error') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 📊 إحصائيات مدمجة --}}
    <div class="row g-2 mb-3">
        <div class="col-6 col-md-3">
            <div class="card border-0 rounded-3 h-100" style="background: #e3f2fd;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="fw-bold mb-0" style="color: #1976d2;">{{ \App\Models\Gym\Member::count() }}</h4>
                            <small style="color: #0d47a1;">إجمالي الأعضاء</small>
                        </div>
                        <i class="ri-team-line fs-3" style="color: #1976d2; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 rounded-3 h-100" style="background: #e8f5e9;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="fw-bold mb-0" style="color: #388e3c;">
                                {{ \App\Models\Gym\Member::where('status', 'active')->count() }}</h4>
                            <small style="color: #1b5e20;">نشط</small>
                        </div>
                        <i class="ri-checkbox-circle-line fs-3" style="color: #388e3c; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 rounded-3 h-100" style="background: #fff3e0;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="fw-bold mb-0" style="color: #f57c00;">
                                {{ \App\Models\Gym\Member::whereMonth('created_at', now()->month)->count() }}</h4>
                            <small style="color: #e65100;">هذا الشهر</small>
                        </div>
                        <i class="ri-user-add-line fs-3" style="color: #f57c00; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 rounded-3 h-100" style="background: #fce4ec;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="fw-bold mb-0" style="color: #c2185b;">
                                {{ \App\Models\Gym\Member::where('status', 'inactive')->count() }}</h4>
                            <small style="color: #880e4f;">غير نشط</small>
                        </div>
                        <i class="ri-user-unfollow-line fs-3" style="color: #c2185b; opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 🔹 Tabs --}}
    <ul class="nav nav-pills mb-3 bg-white rounded-3 p-1 shadow-sm" role="tablist" style="border: 1px solid #e0e0e0;">
        <li class="nav-item flex-fill">
            <button class="nav-link {{ $activeTab === 'list' ? 'active' : '' }} rounded-2 w-100"
                wire:click="setTab('list')" style="padding: 0.5rem;">
                <i class="ri-list-check me-1"></i>{{ __('gym_trans.member_records_tab') }}
            </button>
        </li>
        <li class="nav-item flex-fill">
            <button class="nav-link {{ $activeTab === 'form' ? 'active' : '' }} rounded-2 w-100"
                wire:click="setTab('form')" style="padding: 0.5rem;">
                <i class="ri-user-add-line me-1"></i>{{ __('gym_trans.add_member_tab') }}
            </button>
        </li>
        @if ($activeTab === 'details' && $viewMember)
            <li class="nav-item flex-fill">
                <button class="nav-link active rounded-2 w-100" style="padding: 0.5rem;">
                    <i class="ri-eye-line me-1"></i>تفاصيل العضو
                </button>
            </li>
        @endif
    </ul>

    {{-- 🧾 المحتوى --}}
    <div class="tab-content">

        {{-- 📋 تاب القائمة --}}
        @if ($activeTab === 'list')
            <div class="card border-0 rounded-3 shadow-sm">
                <div class="card-header bg-white border-0 py-2">
                    <div class="row align-items-center g-2">
                        <div class="col-md-4">
                            <h6 class="mb-0 fw-bold" style="color: #424242;">
                                <i class="ri-list-check me-1 text-primary"></i>{{ __('gym_trans.member_records') }}
                            </h6>
                        </div>
                        <div class="col-md-4">
                            <select wire:model.live="statusFilter" class="form-select form-select-sm">
                                <option value="">كل الحالات</option>
                                <option value="active">نشط فقط</option>
                                <option value="inactive">غير نشط</option>
                                <option value="suspended">موقوف</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white">
                                    <i class="ri-search-line"></i>
                                </span>
                                <input type="text" wire:model.live.debounce.300ms="search" class="form-control"
                                    placeholder="ابحث بالاسم أو الهاتف...">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                            <thead style="background: #f5f5f5;">
                                <tr>
                                    <th class="border-0 px-3 py-2" style="width: 50px;">#</th>
                                    <th class="border-0 py-2" style="width: 50px;">صورة</th>
                                    <th class="border-0 py-2">الاسم</th>
                                    <th class="border-0 py-2">الهاتف</th>
                                    <th class="border-0 py-2">الفرع</th>
                                    <th class="border-0 py-2">الاشتراك</th>
                                    <th class="border-0 py-2" style="width: 80px;">الحالة</th>
                                    <th class="border-0 py-2 text-center" style="width: 130px;">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($members as $m)
                                    @php
                                        $lastSub = $m->subscriptions->first();
                                        $isExpiringSoon =
                                            $lastSub &&
                                            $lastSub->end_date &&
                                            $lastSub->end_date->diffInDays(now()) <= 7 &&
                                            $lastSub->end_date->isFuture();
                                    @endphp
                                    <tr style="border-bottom: 1px solid #f0f0f0;">
                                        <td class="px-3 text-muted">{{ $m->id }}</td>
                                        <td>
                                            <img src="{{ $m->photo ? asset($m->photo) : asset('assets/images/default-avatar.png') }}"
                                                class="rounded-circle" width="40" height="40"
                                                style="object-fit: cover; border: 2px solid #e0e0e0;">
                                        </td>
                                        <td>
                                            <strong class="d-block" style="color: #212529;">{{ $m->first_name }}
                                                {{ $m->last_name }}</strong>
                                            <small class="text-muted">{{ $m->code ?? 'N/A' }}</small>
                                        </td>
                                        <td style="color: #616161;">
                                            <i class="ri-phone-line text-primary me-1"></i>{{ $m->phone ?? '-' }}
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark" style="border: 1px solid #e0e0e0;">
                                                {{ $m->branch->name ?? '-' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($lastSub)
                                                <div style="font-size: 0.8rem;">
                                                    <strong
                                                        class="d-block">{{ $lastSub->plan->name ?? 'N/A' }}</strong>
                                                    <small class="text-muted">
                                                        {{ $lastSub->start_date?->format('Y-m-d') }} -
                                                        {{ $lastSub->end_date?->format('Y-m-d') }}
                                                    </small>
                                                    @if ($lastSub->remaining_sessions > 0)
                                                        <br><small class="badge bg-info" style="font-size: 0.7rem;">
                                                            {{ $lastSub->remaining_sessions }} جلسة متبقية
                                                        </small>
                                                    @endif
                                                    @if ($isExpiringSoon)
                                                        <br><small class="badge bg-warning"
                                                            style="font-size: 0.7rem;">
                                                            <i class="ri-alarm-warning-line"></i> ينتهي قريباً!
                                                        </small>
                                                    @endif
                                                </div>
                                            @else
                                                <small class="text-muted">لا يوجد اشتراك</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span
                                                class="badge rounded-pill 
                                                @if ($m->status == 'active') bg-success 
                                                @elseif($m->status == 'inactive') bg-secondary 
                                                @else bg-warning @endif"
                                                style="font-size: 0.75rem;">
                                                {{ __('gym_trans.' . $m->status) }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <button wire:click="viewDetails({{ $m->id }})"
                                                    class="btn btn-outline-info" title="عرض التفاصيل"
                                                    style="padding: 0.25rem 0.5rem;">
                                                    <i class="ri-eye-line"></i>
                                                </button>
                                                <button wire:click="edit({{ $m->id }})"
                                                    class="btn btn-outline-primary" title="تعديل"
                                                    style="padding: 0.25rem 0.5rem;">
                                                    <i class="ri-edit-2-line"></i>
                                                </button>
                                                <button wire:click="delete({{ $m->id }})"
                                                    class="btn btn-outline-danger"
                                                    onclick="confirm('هل أنت متأكد من الحذف؟')||event.stopImmediatePropagation()"
                                                    title="حذف" style="padding: 0.25rem 0.5rem;">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <i class="ri-user-unfollow-line fs-2 text-muted d-block mb-2"></i>
                                            <p class="mb-0 text-muted">{{ __('gym_trans.no_members_found') }}</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 py-2">
                    {{ $members->links() }}
                </div>
            </div>
        @endif

        {{-- ➕ تاب الإضافة/التعديل --}}
        @if ($activeTab === 'form')
            <div class="card border-0 rounded-3 shadow-sm">
                <div class="card-header border-0 py-2"
                    style="background: linear-gradient(135deg, #5e72e4 0%, #825ee4 100%);">
                    <h6 class="mb-0 text-white fw-bold">
                        <i class="ri-user-add-line me-1"></i>
                        {{ $selected_id ? __('gym_trans.edit_member') : __('gym_trans.add_member') }}
                    </h6>
                </div>
                <div class="card-body p-3">
                    <form wire:submit.prevent="save" class="row g-3">

                        {{-- الصورة --}}
                        <div class="col-12 text-center mb-2">
                            <label class="form-label fw-semibold d-block mb-2" style="color: #424242;">
                                <i class="ri-image-add-line me-1"></i>{{ __('gym_trans.member_photo') }}
                            </label>

                            @if ($photo)
                                @if (is_object($photo))
                                    <img src="{{ $photo->temporaryUrl() }}" class="rounded-circle mb-2"
                                        width="100" height="100"
                                        style="object-fit: cover; border: 3px solid #e0e0e0;">
                                @elseif(is_string($photo))
                                    <img src="{{ asset($photo) }}" class="rounded-circle mb-2" width="100"
                                        height="100" style="object-fit: cover; border: 3px solid #e0e0e0;">
                                @endif
                            @else
                                <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-2"
                                    style="width: 100px; height: 100px; border: 3px solid #e0e0e0;">
                                    <i class="ri-user-line fs-2 text-muted"></i>
                                </div>
                            @endif

                            <input type="file" wire:model="photo" class="form-control form-control-sm mx-auto"
                                style="max-width: 250px;">
                            <small class="text-muted d-block mt-1">الحجم الأقصى: 2 ميجا</small>
                        </div>

                        {{-- البيانات الأساسية --}}
                        <div class="col-12">
                            <div class="border-start border-3 ps-2 mb-2" style="border-color: #5e72e4 !important;">
                                <small class="fw-bold" style="color: #424242;"><i
                                        class="ri-user-3-line me-1"></i>البيانات الأساسية</small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold mb-1" style="font-size: 0.85rem;">
                                {{ __('gym_trans.first_name') }} <span class="text-danger">*</span>
                            </label>
                            <input type="text" wire:model="first_name" class="form-control form-control-sm" required
                                placeholder="الاسم الأول">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold mb-1"
                                style="font-size: 0.85rem;">{{ __('gym_trans.last_name') }}</label>
                            <input type="text" wire:model="last_name" class="form-control form-control-sm"
                                placeholder="اسم العائلة">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold mb-1"
                                style="font-size: 0.85rem;">{{ __('gym_trans.gender') }}</label>
                            <select wire:model="gender" class="form-select form-select-sm" required>
                                <option value="">اختر</option>
                                <option value="male">{{ __('gym_trans.male') }}</option>
                                <option value="female">{{ __('gym_trans.female') }}</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold mb-1"
                                style="font-size: 0.85rem;">{{ __('gym_trans.birthdate') }}</label>
                            <input type="date" wire:model="birthdate" class="form-control form-control-sm">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold mb-1"
                                style="font-size: 0.85rem;">{{ __('gym_trans.national_id') }}</label>
                            <input type="text" wire:model="national_id" class="form-control form-control-sm"
                                placeholder="الرقم القومي">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold mb-1"
                                style="font-size: 0.85rem;">{{ __('gym_trans.branch') }}</label>
                            <select wire:model="branch_id" class="form-select form-select-sm">
                                <option value="">اختر الفرع</option>
                                @foreach ($branches as $b)
                                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- معلومات الاتصال --}}
                        <div class="col-12 mt-3">
                            <div class="border-start border-3 ps-2 mb-2" style="border-color: #2dce89 !important;">
                                <small class="fw-bold" style="color: #424242;"><i
                                        class="ri-phone-line me-1"></i>معلومات الاتصال</small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold mb-1"
                                style="font-size: 0.85rem;">{{ __('gym_trans.phone') }}</label>
                            <input type="text" wire:model="phone" class="form-control form-control-sm" required
                                placeholder="01xxxxxxxxx">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold mb-1"
                                style="font-size: 0.85rem;">{{ __('gym_trans.email') }}</label>
                            <input type="email" wire:model="email" class="form-control form-control-sm"
                                placeholder="example@mail.com">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold mb-1"
                                style="font-size: 0.85rem;">{{ __('gym_trans.status') }}</label>
                            <select wire:model="status" class="form-select form-select-sm">
                                <option value="active">{{ __('gym_trans.active') }}</option>
                                <option value="inactive">{{ __('gym_trans.inactive') }}</option>
                                <option value="suspended">{{ __('gym_trans.suspended') }}</option>
                            </select>
                        </div>

                        {{-- المعلومات الصحية --}}
                        <div class="col-12 mt-3">
                            <div class="border-start border-3 ps-2 mb-2" style="border-color: #fb6340 !important;">
                                <small class="fw-bold" style="color: #424242;"><i
                                        class="ri-heart-pulse-line me-1"></i>المعلومات الصحية</small>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold mb-1" style="font-size: 0.85rem;">الوزن (كجم)</label>
                            <input type="number" step="0.1" wire:model="weight"
                                class="form-control form-control-sm" placeholder="75.5">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold mb-1" style="font-size: 0.85rem;">الطول (سم)</label>
                            <input type="number" step="0.1" wire:model="height"
                                class="form-control form-control-sm" placeholder="175">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold mb-1" style="font-size: 0.85rem;">فصيلة الدم</label>
                            <select wire:model="blood_type" class="form-select form-select-sm">
                                <option value="">اختر</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold mb-1" style="font-size: 0.85rem;">الحالات
                                الطبية</label>
                            <input type="text" wire:model="medical_conditions"
                                class="form-control form-control-sm" placeholder="أمراض مزمنة">
                        </div>

                        {{-- ملاحظات --}}
                        <div class="col-12">
                            <label class="form-label fw-semibold mb-1" style="font-size: 0.85rem;">
                                <i class="ri-file-text-line me-1"></i>{{ __('gym_trans.notes') }}
                            </label>
                            <textarea wire:model="notes" class="form-control form-control-sm" rows="2" placeholder="ملاحظات إضافية..."></textarea>
                        </div>

                        {{-- الأزرار --}}
                        <div class="col-12 text-end mt-3 pt-2 border-top">
                            <button type="submit" class="btn btn-success btn-sm px-4 rounded-pill">
                                <i class="ri-save-line me-1"></i>{{ __('gym_trans.save') }}
                            </button>
                            <button type="button" class="btn btn-light btn-sm px-4 rounded-pill"
                                wire:click="setTab('list')">
                                <i class="ri-close-line me-1"></i>{{ __('gym_trans.cancel') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- 👁️ تاب التفاصيل --}}
        @if ($activeTab === 'details' && $viewMember)
            <div class="card border-0 rounded-3 shadow-sm">
                <div class="card-header border-0 py-2"
                    style="background: linear-gradient(135deg, #11cdef 0%, #1171ef 100%);">
                    <div class="d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 text-white fw-bold">
                            <i class="ri-eye-line me-1"></i>تفاصيل العضو: {{ $viewMember->first_name }}
                            {{ $viewMember->last_name }}
                        </h6>
                        <button class="btn btn-sm btn-light" wire:click="setTab('list')">
                            <i class="ri-close-line"></i> إغلاق
                        </button>
                    </div>
                </div>
                <div class="card-body p-3">
                    <div class="row g-3">

                        {{-- الصورة والمعلومات الأساسية --}}
                        <div class="col-md-3 text-center">
                            <img src="{{ $viewMember->photo ? asset($viewMember->photo) : asset('assets/images/default-avatar.png') }}"
                                class="rounded-circle mb-2" width="120" height="120"
                                style="object-fit: cover; border: 3px solid #e0e0e0;">
                            <h6 class="fw-bold mb-0">{{ $viewMember->first_name }} {{ $viewMember->last_name }}</h6>
                            <small class="text-muted d-block">{{ $viewMember->code }}</small>
                            <span
                                class="badge rounded-pill mt-2
                                @if ($viewMember->status == 'active') bg-success 
                                @elseif($viewMember->status == 'inactive') bg-secondary 
                                @else bg-warning @endif">
                                {{ __('gym_trans.' . $viewMember->status) }}
                            </span>
                        </div>

                        {{-- المعلومات --}}
                        <div class="col-md-9">
                            <div class="row g-2">

                                {{-- قسم المعلومات الشخصية --}}
                                <div class="col-12">
                                    <div class="border-start border-3 ps-2 mb-2"
                                        style="border-color: #5e72e4 !important;">
                                        <small class="fw-bold" style="color: #424242;">المعلومات الشخصية</small>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <small class="text-muted d-block">الجنس</small>
                                    <strong
                                        style="font-size: 0.9rem;">{{ $viewMember->gender ? __('gym_trans.' . $viewMember->gender) : '-' }}</strong>
                                </div>

                                <div class="col-md-4">
                                    <small class="text-muted d-block">تاريخ الميلاد</small>
                                    <strong style="font-size: 0.9rem;">{{ $viewMember->birthdate ?? '-' }}</strong>
                                </div>

                                <div class="col-md-4">
                                    <small class="text-muted d-block">الرقم القومي</small>
                                    <strong style="font-size: 0.9rem;">{{ $viewMember->national_id ?? '-' }}</strong>
                                </div>

                                {{-- قسم معلومات الاتصال --}}
                                <div class="col-12 mt-2">
                                    <div class="border-start border-3 ps-2 mb-2"
                                        style="border-color: #2dce89 !important;">
                                        <small class="fw-bold" style="color: #424242;">معلومات الاتصال</small>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <small class="text-muted d-block">الهاتف</small>
                                    <strong style="font-size: 0.9rem;">{{ $viewMember->phone ?? '-' }}</strong>
                                </div>

                                <div class="col-md-4">
                                    <small class="text-muted d-block">البريد الإلكتروني</small>
                                    <strong style="font-size: 0.9rem;">{{ $viewMember->email ?? '-' }}</strong>
                                </div>

                                <div class="col-md-4">
                                    <small class="text-muted d-block">الفرع</small>
                                    <strong style="font-size: 0.9rem;">{{ $viewMember->branch->name ?? '-' }}</strong>
                                </div>

                                {{-- قسم المعلومات الصحية --}}
                                <div class="col-12 mt-2">
                                    <div class="border-start border-3 ps-2 mb-2"
                                        style="border-color: #fb6340 !important;">
                                        <small class="fw-bold" style="color: #424242;">المعلومات الصحية</small>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <small class="text-muted d-block">الوزن</small>
                                    <strong
                                        style="font-size: 0.9rem;">{{ $viewMember->weight ? $viewMember->weight . ' كجم' : '-' }}</strong>
                                </div>

                                <div class="col-md-3">
                                    <small class="text-muted d-block">الطول</small>
                                    <strong
                                        style="font-size: 0.9rem;">{{ $viewMember->height ? $viewMember->height . ' سم' : '-' }}</strong>
                                </div>

                                <div class="col-md-3">
                                    <small class="text-muted d-block">فصيلة الدم</small>
                                    <strong style="font-size: 0.9rem;">{{ $viewMember->blood_type ?? '-' }}</strong>
                                </div>

                                <div class="col-md-3">
                                    <small class="text-muted d-block">الحالات الطبية</small>
                                    <strong
                                        style="font-size: 0.9rem;">{{ $viewMember->medical_conditions ?? '-' }}</strong>
                                </div>

                                {{-- ملاحظات --}}
                                @if ($viewMember->notes)
                                    <div class="col-12 mt-2">
                                        <div class="border-start border-3 ps-2 mb-2"
                                            style="border-color: #f5365c !important;">
                                            <small class="fw-bold" style="color: #424242;">ملاحظات</small>
                                        </div>
                                        <p class="mb-0" style="font-size: 0.9rem; color: #616161;">
                                            {{ $viewMember->notes }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- الاشتراكات --}}
                        <div class="col-12 mt-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="border-start border-3 ps-2" style="border-color: #f5b700 !important;">
                                    <strong style="color: #424242;"><i class="ri-vip-crown-line me-1"></i>الاشتراكات
                                        ({{ $subscriptions->count() }})</strong>
                                </div>
                             
                            </div>

                            {{-- Form إضافة اشتراك --}}
                            @if ($showSubscriptionForm)
                                <div class="card border-warning mb-2" style="border-width: 2px;">
                                    <div class="card-body p-2">
                                        <form wire:submit.prevent="saveSubscription">
                                            <div class="row g-2">
                                                <div class="col-md-4">
                                                    <label class="form-label mb-1"
                                                        style="font-size: 0.8rem;">الخطة</label>
                                                    <select wire:model="sub_plan_id"
                                                        class="form-select form-select-sm" required>
                                                        <option value="">اختر الخطة</option>
                                                        @foreach (\App\Models\Gym\MembershipPlan::where('is_active', true)->get() as $plan)
                                                            <option value="{{ $plan->id }}">{{ $plan->name }} -
                                                                {{ $plan->price }} جنيه</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label mb-1"
                                                        style="font-size: 0.8rem;">من</label>
                                                    <input type="date" wire:model="sub_start_date"
                                                        class="form-control form-control-sm" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label mb-1"
                                                        style="font-size: 0.8rem;">إلى</label>
                                                    <input type="date" wire:model="sub_end_date"
                                                        class="form-control form-control-sm" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label mb-1"
                                                        style="font-size: 0.8rem;">السعر</label>
                                                    <input type="number" wire:model="sub_price"
                                                        class="form-control form-control-sm" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label mb-1"
                                                        style="font-size: 0.8rem;">المدفوع</label>
                                                    <input type="number" wire:model="sub_paid_amount"
                                                        class="form-control form-control-sm" required>
                                                </div>
                                                <div class="col-md-6 d-flex align-items-end gap-1">
                                                    <button type="submit" class="btn btn-success btn-sm flex-fill">
                                                        <i class="ri-save-line"></i> حفظ
                                                    </button>
                                                    <button type="button" wire:click="closeSubscriptionForm"
                                                        class="btn btn-secondary btn-sm flex-fill">
                                                        <i class="ri-close-line"></i> إلغاء
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endif

                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-0" style="font-size: 0.85rem;">
                                    <thead style="background: #f8f9fa;">
                                        <tr>
                                            <th class="py-1">الخطة</th>
                                            <th class="py-1">من - إلى</th>
                                            <th class="py-1">المبلغ</th>
                                            <th class="py-1">المدفوع</th>
                                            <th class="py-1">الحالة</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($subscriptions as $sub)
                                            @php
                                                $isExpired = $sub->end_date && $sub->end_date->isPast();
                                                $isExpiringSoon =
                                                    $sub->end_date &&
                                                    $sub->end_date->diffInDays(now()) <= 7 &&
                                                    $sub->end_date->isFuture();
                                            @endphp
                                            <tr>
                                                <td>
                                                    <strong>{{ $sub->plan->name ?? 'N/A' }}</strong>
                                                    @if ($sub->trainer)
                                                        <br><small class="text-muted">مدرب:
                                                            {{ $sub->trainer->name }}</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ $sub->start_date?->format('Y-m-d') }}<br>
                                                    <small>{{ $sub->end_date?->format('Y-m-d') }}</small>
                                                    @if ($isExpiringSoon)
                                                        <br><span class="badge bg-warning" style="font-size: 0.7rem;">
                                                            <i class="ri-alarm-warning-line"></i> ينتهي قريباً
                                                        </span>
                                                    @endif
                                                </td>
                                                <td><strong>{{ $sub->total ?? 0 }} جنيه</strong></td>
                                                <td>
                                                    <span class="text-success">{{ $sub->paid_amount ?? 0 }}</span>
                                                    @if ($sub->remaining_amount > 0)
                                                        <br><small class="text-danger">متبقي:
                                                            {{ $sub->remaining_amount }}</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge 
                                                        @if ($sub->status == 'active') bg-success
                                                        @elseif($sub->status == 'expired') bg-secondary
                                                        @else bg-warning @endif">
                                                        {{ $sub->status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-2">لا توجد
                                                    اشتراكات</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- الحصص الخاصة --}}
                        <div class="col-12 mt-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="border-start border-3 ps-2" style="border-color: #5e72e4 !important;">
                                    <strong style="color: #424242;"><i class="ri-user-star-line me-1"></i>الحصص الخاصة
                                        ({{ $privateSessions->count() }})</strong>
                                </div>
                              
                            </div>

                            {{-- Form إضافة حصة --}}
                            @if ($showSessionForm)
                                <div class="card border-primary mb-2" style="border-width: 2px;">
                                    <div class="card-body p-2">
                                        <form wire:submit.prevent="saveSession">
                                            <div class="row g-2">
                                                <div class="col-md-3">
                                                    <label class="form-label mb-1"
                                                        style="font-size: 0.8rem;">المدرب</label>
                                                    <select wire:model="session_trainer_id"
                                                        class="form-select form-select-sm" required>
                                                        <option value="">اختر المدرب</option>
                                                        @foreach (\App\Models\Gym\Trainer::where('status', 'active')->get() as $trainer)
                                                            <option value="{{ $trainer->id }}">{{ $trainer->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label mb-1"
                                                        style="font-size: 0.8rem;">التاريخ</label>
                                                    <input type="date" wire:model="session_date"
                                                        class="form-control form-control-sm" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label mb-1"
                                                        style="font-size: 0.8rem;">من</label>
                                                    <input type="time" wire:model="session_start_time"
                                                        class="form-control form-control-sm" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label mb-1"
                                                        style="font-size: 0.8rem;">إلى</label>
                                                    <input type="time" wire:model="session_end_time"
                                                        class="form-control form-control-sm" required>
                                                </div>
                                                <div class="col-md-1">
                                                    <label class="form-label mb-1"
                                                        style="font-size: 0.8rem;">السعر</label>
                                                    <input type="number" wire:model="session_price"
                                                        class="form-control form-control-sm" required>
                                                </div>
                                                <div class="col-md-2 d-flex align-items-end gap-1">
                                                    <button type="submit" class="btn btn-success btn-sm">
                                                        <i class="ri-save-line"></i> حفظ
                                                    </button>
                                                    <button type="button" wire:click="closeSessionForm"
                                                        class="btn btn-secondary btn-sm">
                                                        إلغاء
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endif

                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-0" style="font-size: 0.85rem;">
                                    <thead style="background: #f8f9fa;">
                                        <tr>
                                            <th class="py-1">التاريخ</th>
                                            <th class="py-1">الوقت</th>
                                            <th class="py-1">المدرب</th>
                                            <th class="py-1">السعر</th>
                                            <th class="py-1">الحالة</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($privateSessions->take(10) as $session)
                                            <tr>
                                                <td>{{ $session->session_date?->format('Y-m-d') }}</td>
                                                <td>{{ $session->start_time ?? '-' }} -
                                                    {{ $session->end_time ?? '-' }}</td>
                                                <td>{{ $session->trainer->name ?? 'N/A' }}</td>
                                                <td><strong>{{ $session->price ?? 0 }} جنيه</strong></td>
                                                <td>
                                                    <span
                                                        class="badge 
                                                        @if ($session->status == 'completed') bg-success
                                                        @elseif($session->status == 'scheduled') bg-primary
                                                        @elseif($session->status == 'canceled') bg-danger
                                                        @else bg-warning @endif">
                                                        {{ $session->status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-2">لا توجد حصص
                                                    خاصة</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- أزرار إضافية --}}
                        <div class="col-12 text-end mt-3 pt-2 border-top">
                            <button class="btn btn-sm btn-primary px-3 rounded-pill"
                                wire:click="edit({{ $viewMember->id }})">
                                <i class="ri-edit-2-line me-1"></i>تعديل البيانات
                            </button>
                            <button class="btn btn-sm btn-outline-secondary px-3 rounded-pill"
                                wire:click="setTab('list')">
                                <i class="ri-arrow-right-line me-1"></i>العودة للقائمة
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>

<style>
    .nav-pills .nav-link {
        transition: all 0.2s ease;
        color: #616161;
        font-size: 0.9rem;
    }

    .nav-pills .nav-link.active {
        background: linear-gradient(135deg, #5e72e4 0%, #825ee4 100%);
        color: white;
    }

    .nav-pills .nav-link:hover:not(.active) {
        background-color: #f5f5f5;
    }

    .table tbody tr {
        transition: all 0.2s ease;
    }

    .table tbody tr:hover {
        background-color: #f9f9f9;
    }

    .btn-group .btn {
        transition: all 0.2s ease;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #5e72e4;
        box-shadow: 0 0 0 0.1rem rgba(94, 114, 228, 0.25);
    }
</style>
