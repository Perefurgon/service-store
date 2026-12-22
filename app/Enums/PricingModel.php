<?php

namespace App\Enums;

/** Модель оплаты сервиса. */
enum PricingModel: string
{
    case Free = 'FREE';
    case Freemium = 'FREEMIUM';
    case Paid = 'PAID';

    public function title(): string
    {
        return match ($this) {
            self::Free => 'Бесплатно',
            self::Freemium => 'Freemium',
            self::Paid => 'Платно',
        };
    }
}
