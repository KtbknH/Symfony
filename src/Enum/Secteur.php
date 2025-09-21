<?php
namespace App\Enum;

enum Secteur: string
{
    case PRIVE = 'PRIVE';
    case PUBLIC = 'PUBLIC';

    public static function getValues(): array
    {
        return array_column(self::cases(), 'value');
    }
}

