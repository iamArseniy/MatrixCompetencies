<?php

namespace App\Enum;

enum Status: string
{
    case INCOMPLETED = 'INCOMPLETED';
    case INREVIEW = 'INREVIEW';
    case COMPLETED = 'COMPLETED';

}
