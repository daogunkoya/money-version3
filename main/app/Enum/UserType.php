<?php

namespace App\Enum;


enum UserType: string
{
    case ADMIN = 'admin';
    case MANAGER = 'manager';
    case AGENT = 'agent';
    case CUSTOMER = 'customer';

    public static function adminManagerPrivileged(): array
    {
        return [
            self::ADMIN->value,
            self::MANAGER->value,
        ];
    }


}
