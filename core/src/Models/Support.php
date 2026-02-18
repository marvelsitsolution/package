<?php

namespace SaiAshirwadInformatia\Core\Models;


use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\Contact
 *
 * @property int $id
 * @property string \SaiAshirwadInformatia\Models\Group|null $group
 * @property int|null $group_id
 * @property string $type
 * @property string $name
 * @property string $email
 * @property string|null $mobile
 * @property string|null $message
 * @property array|null $extras
 * @property \Illuminate\Support\Carbon|null $replied_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static Builder|\SaiAshirwadInformatia\Core\Models\Support newModelQuery()
 * @method static Builder|\SaiAshirwadInformatia\Core\Models\Support newQuery()
 * @method static Builder|\SaiAshirwadInformatia\Core\Models\Support query()
 * @method static Builder|\SaiAshirwadInformatia\Core\Models\Support replied()
 * @method static Builder|\SaiAshirwadInformatia\Core\Models\Support search(string $term = '')
 * @method static Builder|\SaiAshirwadInformatia\Core\Models\Support whereCreatedAt($value)
 * @method static Builder|\SaiAshirwadInformatia\Core\Models\Support whereEmail($value)
 * @method static Builder|\SaiAshirwadInformatia\Core\Models\Support whereId($value)
 * @method static Builder|\SaiAshirwadInformatia\Core\Models\Support whereGroupId($value)
 * @method static Builder|\SaiAshirwadInformatia\Core\Models\Support whereType($value)
 * @method static Builder|\SaiAshirwadInformatia\Core\Models\Support whereMessage($value)
 * @method static Builder|\SaiAshirwadInformatia\Core\Models\Support whereMobile($value)
 * @method static Builder|\SaiAshirwadInformatia\Core\Models\Support whereName($value)
 * @method static Builder|\SaiAshirwadInformatia\Core\Models\Support whereRepliedAt($value)
 * @method static Builder|\SaiAshirwadInformatia\Core\Models\Support whereUpdatedAt($value)
 * @mixin \Illuminate\Database\Eloquent\Model
 */
class Support extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_id', 'type', 'name', 'email', 'mobile', 'message', 'replied_at', 'extras'
    ];

    protected function casts(): array
    {
        return [
            'replied_at' => 'datetime',
            'type' => config('core.enums.support_type'),
            'extras' => 'array',
        ];
    }

    public function scopeReplied($query)
    {
        return $query->whereNotNull('replied_at');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(config('core.models.group'));
    }

    public function scopeSearch(Builder $builder, string $term = ''): Builder
    {
        $term = trim($term);

        if (empty($term)) {
            return $builder;
        }
        $builder->whereAny(
            ['name', 'email', 'mobile', 'extras'], 'like', '%' . $term . '%'
        );

        return $builder;
    }
}
