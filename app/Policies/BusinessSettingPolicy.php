<?php

namespace App\Policies;

use App\Models\BusinessSetting;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BusinessSettingPolicy
{
    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, BusinessSetting $businessSetting): bool
    {
        return $user->hasRole('Administrador');
    }
}
