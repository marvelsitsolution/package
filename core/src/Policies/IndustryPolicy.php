<?php

namespace SaiAshirwadInformatia\Core\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use SaiAshirwadInformatia\Core\Models\Industry;

class IndustryPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user)
    {
        return $user->isSuperAdmin();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Industry|\App\Models\Industry $industry)
    {
        return $user->isSuperAdmin();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user)
    {
        return $user->isSuperAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Industry|\App\Models\Industry $industry)
    {
        return $user->isSuperAdmin();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Industry|\App\Models\Industry $industry)
    {
        return $user->isSuperAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Industry|\App\Models\Industry $industry)
    {
        return $user->isSuperAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Industry|\App\Models\Industry $industry)
    {
        return $user->isSuperAdmin();
    }
}
