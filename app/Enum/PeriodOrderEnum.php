<?php

namespace App\Enum;

enum PeriodOrderEnum : string
{
    case MONTHLY     = 'monthly';
    case SEMI_ANNUAL = 'semi_annual';
    case ANNUAL      = 'annual';
    case Q1          = 'q1';
    case Q2          = 'q2';
    case Q3          = 'q3';
    case Q4          = 'q4';


    public function label(): string
    {
        return __("orders.$this->value");
    }

}
