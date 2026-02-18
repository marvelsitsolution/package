<?php

namespace SaiAshirwadInformatia\Core\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use SaiAshirwadInformatia\Core\Database\Factories\IndustryFactory;
use SaiAshirwadInformatia\Core\Models\Traits\HasHash;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * App\Models\Industry
 *
 * @property int $id
 * @property int|null $logo_id
 * @property string $name
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Company[] $companies
 * @property-read int|null $companies_count
 * @method static \Database\Factories\IndustryFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|Industry newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Industry newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Industry query()
 * @method static \Illuminate\Database\Eloquent\Builder|Industry whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Industry whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Industry whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Industry whereLogoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Industry whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Industry whereUpdatedAt($value)
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Project[] $projects
 * @property-read int|null $projects_count
 * @property-read \App\Models\Media|null $logo
 * @method static Builder|Industry search(string $term = '')
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @mixin \Eloquent
 */
class Industry extends Model
{
    use HasFactory;
    use LogsActivity;
    use HasHash;

    protected $fillable = ['name', 'description'];

    public function logo(): BelongsTo
    {
        return $this->belongsTo(config('core.models.media'), 'logo_id');
    }

    public function companies(): HasMany
    {
        return $this->hasMany(config('core.models.company'));
    }

    public function projects(): HasManyThrough
    {
        return $this->hasManyThrough(config('core.models.project'), config('core.models.company'));
    }

    public function scopeSearch(Builder $builder, string $term = ''): Builder
    {
        $term = trim($term, '');

        if (empty($term)) {
            return $builder;
        }

        return $builder->where(
            fn($q) => $q->where('name', 'like', '%' . $term . '%')
                ->orWhere('description', 'like', '%' . $term . '%')
        );
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('industries');
    }

    protected static function newFactory()
    {
        return resolve(IndustryFactory::class);
    }
}
