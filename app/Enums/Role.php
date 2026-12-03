<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Support = 'support';
    case Client = 'client';
    case User = 'user';

    public function label(): string
    {
        return __('ui.roles.'.$this->value);
    }

    public function description(): string
    {
        return __('ui.role_help.'.$this->value);
    }

    public function isStaff(): bool
    {
        return $this === self::Admin || $this === self::Support;
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
