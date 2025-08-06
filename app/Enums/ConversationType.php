<?php

namespace App\Enums;

use Illuminate\Validation\Rules\Enum as RulesEnum;
class ConversationType extends RulesEnum
{
    const SELF = 'self';
    const PRIVATE = 'private';
    const GROUP = 'group';

    /**
     * Get an array of all constants.
     *
     * @return array
     */
    public static function map(): array
    {
        return [
            self::SELF,
            self::PRIVATE,
            self::GROUP,
        ];
    }
}
