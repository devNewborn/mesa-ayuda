<?php

namespace App\Enums;

enum TicketPriority: string
{
    case Baja = 'baja';
    case Media = 'media';
    case Alta = 'alta';

    public function label()
    {
        return match ($this) {
            self::Baja => ucfirst(self::Baja->value),
            self::Media => ucfirst(self::Media->value),
            self::Alta => ucfirst(self::Alta->value),
        };
    }
}
