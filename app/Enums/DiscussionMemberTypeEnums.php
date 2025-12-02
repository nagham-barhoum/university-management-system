<?php

namespace App\Enums;

enum DiscussionMemberTypeEnums : int
{

    case Inner = 0;
    case Otter = 1;
    public static function getMemberTypeEnums(): array
    {
        return [
            'Inner' => self::Inner,
            'Otter' => self::Otter,
        ];
    }
}
