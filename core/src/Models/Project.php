<?php

namespace SaiAshirwadInformatia\Core\Models;

use App\Enums\FeatureType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use SaiAshirwadInformatia\Core\Casts\ReportingColumnsCast;
use SaiAshirwadInformatia\Core\Database\Factories\ProjectFactory;
use SaiAshirwadInformatia\Core\Models\Traits\HasHash;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * App\Models\Project
 *
 * @property int $id
 * @property int $company_id
 * @property int|null $logo_id
 * @property int|null $top_banner_id
 * @property int|null $bottom_banner_id
 * @property string $name
 * @property string $slug
 * @property array|null $settings
 * @property \Illuminate\Support\Carbon|null $started_at
 * @property \Illuminate\Support\Carbon|null $closed_at
 * @property string|null $seo_title
 * @property string|null $seo_description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \App\Models\Media|null $bottom_banner
 * @property-read \App\Models\Company|null $company
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Feature> $features
 * @property-read int|null $features_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Field> $fields
 * @property-read int|null $fields_count
 * @property-read \App\Models\Media|null $logo
 * @property-read \App\Models\Media|null $top_banner
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @property-read mixed $defaultReporting
 * @method static \Database\Factories\ProjectFactory factory($count = null, $state = [])
 * @method static Builder|Project newModelQuery()
 * @method static Builder|Project newQuery()
 * @method static Builder|Project query()
 * @method static Builder|Project search(string $term = '')
 * @method static Builder|Project whereBottomBannerId($value)
 * @method static Builder|Project whereClosedAt($value)
 * @method static Builder|Project whereCompanyId($value)
 * @method static Builder|Project whereCreatedAt($value)
 * @method static Builder|Project whereId($value)
 * @method static Builder|Project whereLogoId($value)
 * @method static Builder|Project whereName($value)
 * @method static Builder|Project whereSeoDescription($value)
 * @method static Builder|Project whereSeoTitle($value)
 * @method static Builder|Project whereSettings($value)
 * @method static Builder|Project whereSlug($value)
 * @method static Builder|Project whereStartedAt($value)
 * @method static Builder|Project whereTopBannerId($value)
 * @method static Builder|Project whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Project extends Model
{
    use HasFactory;
    use LogsActivity;
    use HasHash;

    protected $fillable = [
        'company_id', 'name', 'slug', 'settings', 'started_at', 'closed_at', 'expires_at',
        'logo_id', 'top_banner_id', 'bottom_banner_id', 'group_id'
    ];

    protected $casts = [
        'settings' => 'json',
        'started_at' => 'datetime',
        'closed_at' => 'datetime',
        'expires_at' => 'datetime'
    ];

    public function defaultReporting(): Attribute
    {
        return Attribute::get(function () {
            $value = $this->settings['default_reporting'] ?? 'state';
            $enum = config('core.enums.reporting_columns');
            if (!($value instanceof $enum)) {
                $value = $enum::tryFrom($value);
            }
            return $value;
        });
    }

    public function hasFeature(FeatureType|array $featureType): bool
    {
        if (!is_array($featureType)) {
            $featureType = [$featureType];
        }
        foreach ($featureType as $type) {
            if ($this->features->pluck('type')->contains($type)) {
                return true;
            }
        }

        return false;
    }

    public function features(): HasMany
    {
        return $this->hasMany(config('core.models.feature'));
    }

    public function media(): HasMany
    {
        return $this->hasMany(config('core.models.media'));
    }

    public function logo(): BelongsTo
    {
        return $this->belongsTo(config('core.models.media'), 'logo_id');
    }

    public function top_banner(): BelongsTo
    {
        return $this->belongsTo(config('core.models.media'), 'top_banner_id');
    }

    public function bottom_banner(): BelongsTo
    {
        return $this->belongsTo(config('core.models.media'), 'bottom_banner_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(config('core.models.company'));
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(config('core.models.user'))
            ->withTimestamps();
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

        return $builder->where(
            fn($q) => $q->where('name', 'like', '%' . $term . '%')
                ->orWhere('slug', 'like', '%' . $term . '%')
                ->orWhereHas('company', fn($q) => $q->where('name', 'like', '%' . $term . '%'))
        );
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->useLogName('projects');
    }

    protected static function newFactory()
    {
        return resolve(ProjectFactory::class);
    }
}
