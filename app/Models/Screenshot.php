<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Скриншот сервиса для галереи. В БД хранится путь относительно public/uploads. */
class Screenshot extends Model
{
    protected $fillable = ['file_path', 'caption', 'sort_order'];

    /** @return BelongsTo<Service, $this> */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    protected function url(): Attribute
    {
        return Attribute::get(fn (): string => asset('uploads/'.$this->file_path));
    }
}
