<?php

namespace SaiAshirwadInformatia\Core\Models;

use App\Enums\FeatureType;
use Database\Factories\FeatureFactory;
use Eloquent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * App\Models\Feature
 *
 * @property int $id
 * @property int $project_id
 * @property FeatureType $type
 * @property array|null $options
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read \App\Models\Project|null $project
 * @method static FeatureFactory factory($count = null, $state = [])
 * @method static Builder|Feature newModelQuery()
 * @method static Builder|Feature newQuery()
 * @method static Builder|Feature query()
 * @method static Builder|Feature whereCreatedAt($value)
 * @method static Builder|Feature whereId($value)
 * @method static Builder|Feature whereOptions($value)
 * @method static Builder|Feature whereProjectId($value)
 * @method static Builder|Feature whereType($value)
 * @method static Builder|Feature whereUpdatedAt($value)
 * @mixin Eloquent
 */
class Feature extends Model
{
    use HasFactory;

    protected $fillable = ['project_id', 'type', 'options'];

    protected function casts(): array
    {
        return [
            'type' => FeatureType::class,
            'options' => 'json'
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(config('core.models.project'));
    }

}
