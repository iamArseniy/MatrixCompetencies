<?php
namespace App\Enum;

enum RoleType: string
{
    case EMPLOYEE = 'ROLE_EMPLOYEE';
    case LEAD = 'ROLE_LEAD';
    case ADMIN = 'ROLE_ADMIN';

}
