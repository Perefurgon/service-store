<?php

namespace App\Enums;

/** Статус обращения из формы обратной связи. */
enum FeedbackStatus: string
{
    case New = 'NEW';
    case Read = 'READ';
    case Done = 'DONE';

    public function title(): string
    {
        return match ($this) {
            self::New => 'Новое',
            self::Read => 'Прочитано',
            self::Done => 'Обработано',
        };
    }
}
