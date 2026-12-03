<?php

namespace App\Enums;

enum TicketCategory: string
{
    case Project = 'project';
    case Support = 'support';
    case Partnership = 'partnership';
    case Billing = 'billing';
    case Other = 'other';

    public function label(): string
    {
        return __('ui.categories.'.$this->value);
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
