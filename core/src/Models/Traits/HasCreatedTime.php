<?php

namespace SaiAshirwadInformatia\Core\Models\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * @property-read string $createdTime
 */
trait HasCreatedTime
{
    public function createdTime(): Attribute
    {
        return Attribute::get(
            fn () => $this->created_at->timezone('Asia/Kolkata')->format('d/m/Y h:i A').
                ' ('.$this->created_at->timezone('Asia/Kolkata')->diffForHumans().')'
        );
    }
}
