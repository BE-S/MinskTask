<?php

namespace App\Enums;

enum TaskStatus: string
{
    case PLANNED = "Новая";
    case IN_PROGRESS = "В работе";
    case DONE = "Выполнена";

    public static function status(): array
    {
        return self::cases();
    }

    public static function random(): string
    {
        return self::cases()[array_rand(self::cases())]->value;
    }

    public static function onlyValue(): array
    {
        return array_column(self::cases(), "value");
    }
}
