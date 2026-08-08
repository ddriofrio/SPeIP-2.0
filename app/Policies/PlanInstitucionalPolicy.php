<?php

namespace App\Policies;

use App\Models\PlanInstitucional;
use App\Models\User;

class PlanInstitucionalPolicy
{
    public function view(User $user, PlanInstitucional $plan): bool
    {
        return $plan->user_id === $user->id;
    }

    public function update(User $user, PlanInstitucional $plan): bool
    {
        return $plan->user_id === $user->id;
    }

    public function delete(User $user, PlanInstitucional $plan): bool
    {
        return $plan->user_id === $user->id;
    }
}
