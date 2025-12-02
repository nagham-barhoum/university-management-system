<?php

namespace App\Enums;

enum GenderEnums : int
{

    case Male = 0;
    case FEMALE = 1;
    public static function getGenderEnums(): array
    {
        return [
            'Male' => self::Male,
            'FEMALE' => self::FEMALE,
        ];
    }
}
