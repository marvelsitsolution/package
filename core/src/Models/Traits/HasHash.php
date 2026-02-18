<?php

namespace SaiAshirwadInformatia\Core\Models\Traits;


use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Vinkla\Hashids\Facades\Hashids;

/**
 * @property-read string $hash
 * @method static Builder|Model|null fromHash(string $hash)
 * @method static Builder|Model fromHashOrFail(string $hash)
 */
trait HasHash
{
    public function hash(): Attribute
    {
        return Attribute::get(
            fn() => Hashids::connection(str(get_called_class())->classBasename()->singular()->snake()->toString())
                ->encode($this->id)
        );
    }

    public function scopeFromHash(Builder $builder, string $hash, array $with = []): Builder|Model|null
    {
        return $builder->where(
            'id',
            Hashids::connection(str(get_called_class())->classBasename()->singular()->snake()->toString())->decode($hash)[0] ?? $hash
        )->with($with)->first();
    }

    public function scopeFromHashOrFail(Builder $builder, string $hash, array $with = []): Builder|Model|null
    {
        return $builder->where(
            'id',
            Hashids::connection(str(get_called_class())->classBasename()->singular()->snake()->toString())->decode($hash)[0] ?? $hash
        )->with($with)->firstOrFail();
    }
}
