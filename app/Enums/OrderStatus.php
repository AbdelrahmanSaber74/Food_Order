<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending        = 'Pending';
    case Accepted       = 'Accepted';
    case Preparing      = 'Preparing';
    case Ready          = 'Ready';
    case OutForDelivery = 'Out for delivery';
    case Delivered      = 'Delivered';
    case Cancelled      = 'Cancelled';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
