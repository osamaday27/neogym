<?php

namespace App\Http\Livewire\Gym;

use Livewire\Component;
use App\Models\Gym\GymClass;
use App\Models\Gym\Trainer;

class ClassCreate extends Component
{
    use \App\Http\Livewire\Concerns\AuthorizesGymAccess;

    public const PERMISSION = \App\Support\GymPermissions::TRAINERS;

    public $name;
    public $trainer_id;
    public $room;
    public $capacity;
    public $weekday;
    public $start_time;
    public $end_time;
    public $notes;

    public $trainers = [];

    protected $rules = [
        'name'        => 'required|string|max:255',
        'trainer_id'  => 'required|integer|exists:gym_trainers,id',
        'room'        => 'required|string|max:255',
        'capacity'    => 'required|integer|min:1',
        'weekday'     => 'required|string',
        'start_time'  => 'required',
        'end_time'    => 'required|after:start_time',
        'notes'       => 'nullable|string',
    ];

    protected $messages = [
        'name.required'        => 'gym_trans.class_name_required',
        'trainer_id.required'  => 'gym_trans.trainer_required',
        'trainer_id.exists'    => 'gym_trans.trainer_invalid',
        'room.required'        => 'gym_trans.room_required',
        'capacity.required'    => 'gym_trans.capacity_required',
        'capacity.min'         => 'gym_trans.capacity_min',
        'weekday.required'     => 'gym_trans.weekday_required',
        'start_time.required'  => 'gym_trans.start_time_required',
        'end_time.required'    => 'gym_trans.end_time_required',
        'end_time.after'       => 'gym_trans.end_time_after',
    ];

    public function mount(): void
    {
        $this->trainers = Trainer::select('id', 'first_name', 'last_name')
            ->orderBy('first_name')
            ->get();
    }

    public function save(): void
    {
        $validated = $this->validate(
            $this->rules,
            $this->localizeMessages()
        );

        GymClass::create([
            'name'       => $validated['name'],
            'trainer_id' => $validated['trainer_id'],
            'room'       => $validated['room'],
            'capacity'   => $validated['capacity'],
            'weekday'    => $validated['weekday'],
            'start_time' => $validated['start_time'],
            'end_time'   => $validated['end_time'],
            'notes'      => $validated['notes'] ?? null,
            'status'     => 'active',
        ]);

        session()->flash('success', __('gym_trans.class_created_success'));

        redirect()->route('classes.index');
    }

    /**
     * نحول مفاتيح الرسائل لـ __()
     */
    protected function localizeMessages(): array
    {
        $messages = [];
        foreach ($this->messages as $rule => $key) {
            $messages[$rule] = __($key);
        }
        return $messages;
    }

    public function render()
    {
        return view('livewire.gym.class-create');
    }
}
