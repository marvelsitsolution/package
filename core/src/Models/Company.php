<?php

namespace SaiAshirwadInformatia\Core\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use SaiAshirwadInformatia\Core\Database\Factories\CompanyFactory;
use SaiAshirwadInformatia\Core\Models\Traits\HasHash;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * App\Models\Company
 *
 * @property int $id
 * @property int $industry_id
 * @property int|null $logo_id
 * @property string $name
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Industry|null $industry
 * @method static \Database\Factories\CompanyFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|Company newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Company newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Company query()
 * @method static \Illuminate\Database\Eloquent\Builder|Company whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Company whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Company whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Company whereIndustryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Company whereLogoId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Company whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Company whereUpdatedAt($value)
 * @property string $domain
 * @property-read \App\Models\Media|null $logo
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Project[] $projects
 * @property-read int|null $projects_count
 * @method static Builder|Company search(string $term = '')
 * @method static Builder|Company whereDomain($value)
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @mixin \Eloquent
 */
class Company extends Model
{
    use HasFactory;
    use LogsActivity;
    use HasHash;

    protected $fillable = ['name', 'description', 'domain', 'industry_id'];

    public function industry(): BelongsTo
    {
        return $this->belongsTo(config('core.models.industry'));
    }

    public function logo(): BelongsTo
    {
        return $this->belongsTo(config('core.models.media'), 'logo_id');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(config('core.models.project'));
    }

    public function scopeSearch(Builder $builder, string $term = ''): Builder
    {
        $term = trim($term);
        if (empty($term)) {
            return $builder;
        }

        return $builder->where(
            fn($q) => $q->where('name', 'like', '%' . $term . '%')
                ->orWhere('domain', 'like', '%' . $term . '%')
                ->orWhere('description', 'like', '%' . $term . '%')
                ->orWhereHas('industry', fn($q) => $q->where('name', 'like', '%' . $term . '%'))
        );
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->useLogName('companies');
    }

    protected static function newFactory()
    {
        return resolve(CompanyFactory::class);
    }
}
