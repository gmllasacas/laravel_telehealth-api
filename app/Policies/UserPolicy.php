<?php

namespace App\Policies;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    /**
     * Create a new policy instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    public function get_patient(User $user, User $patient)
    {
        if (in_array($user->role, [User::ROLE_SUPER_USER])) {
            return true;
        }

        if ($user->id == $patient->id) {
            return true;
        }

        return false;
    }

    public function update_patient(User $user, User $patient)
    {
        if (in_array($user->role, [User::ROLE_SUPER_USER])) {
            return true;
        }

        if ($user->id == $patient->id) {
            return true;
        }

        return false;
    }

    public function impersonate(User $user, User $patient)
    {
        if (in_array($user->role, [User::ROLE_SUPER_USER])) {
            return true;
        }

        if ($patient->role != User::ROLE_CONSUMER) {
            return false;
        }

        if (in_array($user->role, [User::ROLE_INFRA_ADMIN, User::ROLE_CUSTOMER_REP])) {
            return true;
        }

        return false;
    }
}
