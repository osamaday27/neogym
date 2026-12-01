<?php

namespace App\Http\Livewire\Gym;

use Livewire\Component;
use App\Models\Gym\GymClass;
use App\Models\Gym\Trainer;

class ClassEdit extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = \App\Support\GymPermissions::TRAINERS;

    // هنسيبها بدون type علشان ما يحصلش TypeError مع null
    public $class_id;

    public $name;
    public $trainer_id;
    public $room;
    public $capacity;
    public $weekday;
    public $start_time;
    public $end_time;
    public $notes;

    public $trainers = [];

    protected function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'trainer_id'  => 'required|integer|exists:gym_trainers,id',
            'room'        => 'required|string|max:255',
            'capacity'    => 'required|integer|min:1',
            'weekday'     => 'required|string',
            'start_time'  => 'required',
            'end_time'    => 'required|after:start_time',
            'notes'       => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'        => __('gym_trans.class_name_required'),
            'trainer_id.required'  => __('gym_trans.trainer_required'),
            'trainer_id.exists'    => __('gym_trans.trainer_invalid'),
            'room.required'        => __('gym_trans.room_required'),
            'capacity.required'    => __('gym_trans.capacity_required'),
            'capacity.min'         => __('gym_trans.capacity_min'),
            'weekday.required'     => __('gym_trans.weekday_required'),
            'start_time.required'  => __('gym_trans.start_time_required'),
            'end_time.required'    => __('gym_trans.end_time_required'),
            'end_time.after'       => __('gym_trans.end_time_after'),
        ];
    }

    /**
     * هنستقبل الـ id سواء من الـ route أو من @livewire
     * Route مثال:
     *   Route::get('classes/{id}/edit', ClassEdit::class)->name('classes.edit');
     */
    public function mount($id): void
    {
        $this->class_id = $id;

        $class = GymClass::findOrFail($id);

        $this->name       = $class->name;
        $this->trainer_id = $class->trainer_id;
        $this->room       = $class->room;
        $this->capacity   = $class->capacity;
        $this->weekday    = $class->weekday;
        $this->start_time = $class->start_time;
        $this->end_time   = $class->end_time;
        $this->notes      = $class->notes;

        $this->trainers = Trainer::select('id', 'first_name', 'last_name')
            ->orderBy('first_name')
            ->get();
    }

    public function save(): void
    {
        $data = $this->validate();

        $class = GymClass::findOrFail($this->class_id);

        $class->update([
            'name'       => $data['name'],
            'trainer_id' => $data['trainer_id'],
            'room'       => $data['room'],
            'capacity'   => $data['capacity'],
            'weekday'    => $data['weekday'],
            'start_time' => $data['start_time'],
            'end_time'   => $data['end_time'],
            'notes'      => $data['notes'] ?? null,
        ]);

        session()->flash('success', __('gym_trans.class_updated_success'));

        redirect()->route('classes.index');
    }

    public function render()
    {
        return view('livewire.gym.class-edit');
    }
}
