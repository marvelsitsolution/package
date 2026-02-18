<?php

namespace SaiAshirwadInformatia\Core\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use SaiAshirwadInformatia\Core\Models\UserAgent;

class UserAgentPolicy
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
    public function view(User $user, UserAgent|\App\Models\UserAgent $userAgent)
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
    public function update(User $user, UserAgent|\App\Models\UserAgent $userAgent)
    {
        return $user->isSuperAdmin();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, UserAgent|\App\Models\UserAgent $userAgent)
    {
        return $user->isSuperAdmin();
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, UserAgent|\App\Models\UserAgent $userAgent)
    {
        return $user->isSuperAdmin();
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, UserAgent|\App\Models\UserAgent $userAgent)
    {
        return $user->isSuperAdmin();
    }
}
