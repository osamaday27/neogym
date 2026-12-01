<?php

namespace App\Http\Livewire\Concerns;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

/**
 * Livewire 2 components do not ship with authorize(); this trait adds it and
 * enforces the component's module permission on every hydrate (mount + each action).
 */
trait AuthorizesGymAccess
{
    use AuthorizesRequests;

    public function bootAuthorizesGymAccess(): void
    {
        $this->authorize(static::PERMISSION);
    }
}
