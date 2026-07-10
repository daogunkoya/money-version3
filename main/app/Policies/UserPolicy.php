<?php

namespace App\Policies;

use App\User;

use App\Enum\UserType;  

class UserPolicy
{
    /**
     * Create a new policy instance.
     */
    public function __construct()
    {
        //
    }

    public function viewAllData(User $user): bool
    {
       
        return in_array($user->type, UserType::adminManagerPrivileged(), true);
    }

    public function viewAgentData(User $user): bool
    {
        return $user->type === UserType::AGENT->value;
    }

    public function viewCustomerData(User $user): bool
    {
        return $user->type === UserType::CUSTOMER->value;
    }
}
