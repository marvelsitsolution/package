<?php

namespace SaiAshirwadInformatia\Core\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use SaiAshirwadInformatia\Core\Database\Factories\GroupFactory;
use SaiAshirwadInformatia\Core\Models\Traits\HasHash;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * App\Models\Group
 *
 * @property int $id
 * @property int $logo_id
 * @property string $name
 * @property \Illuminate\Support\Carbon $start_date
 * @property \SaiAshirwadInformatia\Core\Models\Media $logo
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Project|null $project
 * @method static \Database\Factories\FeatureFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Feature newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Feature newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Feature query()
 * @method static \Illuminate\Database\Eloquent\Builder|Feature whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Feature whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Feature whereLogoId()
 * @method static \Illuminate\Database\Eloquent\Builder|Feature whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Group extends Model
{
    use HasFactory;
    use HasHash;
    use LogsActivity;

    protected $fillable = ['logo_id', 'name', 'start_date', 'support', 'wati'];

    protected $casts = [
        'start_date' => 'date',
        'support' => 'array',
        'wati' => 'array',
    ];

    public function companies(): HasManyThrough
    {
        return $this->hasManyThrough(Company::class, Project::class, 'group_id', 'id', 'id', 'company_id');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function logo(): BelongsTo
    {
        return $this->belongsTo(config('core.models.media'), 'logo_id');
    }

    public function scopeSearch(Builder $builder, string $term = '')
    {
        $term = trim($term);
        $builder->when($term !== '', fn($q) => $q->where('name', 'like', '%' . $term . '%'));
    }

    protected static function newFactory()
    {
        return resolve(GroupFactory::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('groups')
            ->logFillable()
            ->logOnlyDirty();
    }
}
