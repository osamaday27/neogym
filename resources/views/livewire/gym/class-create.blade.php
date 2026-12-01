<div class="container-fluid">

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

    <div class="card border-0 shadow-sm rounded-2">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">
                <i class="ri-add-circle-line me-1"></i>
                {{ __('gym_trans.add_new_class') }}
            </h5>

            <a href="{{ route('classes.index') }}"
               class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                <i class="ri-arrow-go-back-line"></i>
                {{ __('gym_trans.back_to_classes') }}
            </a>
        </div>

        <div class="card-body">

            <form wire:submit.prevent="save" class="row g-3">

                {{-- Class Name --}}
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

                {{-- Trainer --}}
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

                {{-- Room --}}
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

                {{-- Capacity --}}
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

                {{-- Weekday --}}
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

                {{-- Start Time --}}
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

                {{-- End Time --}}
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

                {{-- Notes --}}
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

                {{-- Actions --}}
                <div class="col-12 d-flex justify-content-end">
                    <button type="submit"
                            class="btn btn-success rounded-pill px-4 shadow-sm">
                        <i class="ri-check-line me-1"></i>
                        {{ __('gym_trans.save_class') }}
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
