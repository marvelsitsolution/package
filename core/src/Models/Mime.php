<?php

namespace SaiAshirwadInformatia\Core\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use SaiAshirwadInformatia\Core\Models\Traits\HasHash;

/**
 * App\Models\Mime
 *
 * @property int $id
 * @property string $name
 * @property string $mime
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Media[] $media
 * @property-read int|null $media_count
 * @method static \Illuminate\Database\Eloquent\Builder|Mime newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Mime newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Mime query()
 * @method static \Illuminate\Database\Eloquent\Builder|Mime whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Mime whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Mime whereMime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Mime whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Mime whereUpdatedAt($value)
 * @property string $extension
 * @property string $description
 * @method static \Illuminate\Database\Eloquent\Builder|Mime whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Mime whereExtension($value)
 * @mixin \Eloquent
 */
class Mime extends Model
{
    use HasHash;

    protected $fillable = ['extension', 'description', 'mime'];

    public function media(): HasMany
    {
        return $this->hasMany(config('core.models.media'));
    }

    public function scopeSearch(Builder $builder, string $term = ''): Builder
    {
        $term = trim($term);
        if ($term === '') {
            return $builder;
        }
        return $builder->where('extension', 'like', '%' . $term . '%')
            ->orWhere('mime', 'like', '%' . $term . '%')
            ->orWhere('description', 'like', '%' . $term . '%');
    }

}
