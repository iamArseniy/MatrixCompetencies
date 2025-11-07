<?php

namespace App\Enum;

enum TestQuestionType: string
{
    case RADIO_BUTTON = 'RADIO';
    case CHECKBOX = 'CHECKBOX';
    case INPUT = 'INPUT';
}
