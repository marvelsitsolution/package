<?php

namespace SaiAshirwadInformatia\Importer\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * SaiAshirwadInformatia\Importer\Models\Import
 *
 * @property int $id
 * @property int $project_id
 * @property string $forable_type
 * @property int $forable_id
 * @property string $path
 * @property string $file_name
 * @property int|null $inserted
 * @property int|null $updated
 * @property int|null $failed
 * @property int|null $total
 * @property int|null $status
 * @property \Illuminate\Support\Carbon|null $started_at
 * @property \Illuminate\Support\Carbon|null $completed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Project|null $project
 *
 * @method static \Database\Factories\ImportFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Import search(string $term = '')
 * @method static \Illuminate\Database\Eloquent\Builder|Import newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Import newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Import query()
 * @method static \Illuminate\Database\Eloquent\Builder|Import whereCompletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Import whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Import whereFailed($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Import whereForableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Import whereForableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Import whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Import whereInserted($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Import wherePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Import whereProjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Import whereStartedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Import whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Import whereTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Import whereUpdated($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Import whereUpdatedAt($value)
 *
 * @property string $className
 *
 * @method static \Illuminate\Database\Eloquent\Builder|Import whereClassName($value)
 *
 * @property string $for
 *
 * @method static \Illuminate\Database\Eloquent\Builder|Import whereFor($value)
 *
 * @mixin \Eloquent
 */
class Import extends Model
{
    use HasFactory;

    protected $fillable = [
        'path', 'file_name', 'className', 'inserted', 'updated', 'failed', 'total',
    ];

    protected $casts = [
        'inserted' => 'integer',
        'updated' => 'integer',
        'failed' => 'integer',
        'total' => 'integer',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'status' => \SaiAshirwadInformatia\Importer\Enums\ImportStatus::class,
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(config('core.models.project'));
    }

    public function rows(): HasMany
    {
        return $this->hasMany(ImportRow::class);
    }

    public function importType(): Attribute
    {
        return Attribute::get(fn () => str($this->className)->classBasename()->headline());
    }

    public function scopeSearch(Builder $builder, string $term = ''): Builder
    {
        $term = trim($term);
        if (empty($term)) {
            return $builder;
        }
        $builder->where('file_name', 'like', "%{$term}%");

        return $builder;
    }
}
