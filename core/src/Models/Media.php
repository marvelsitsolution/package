<?php

namespace SaiAshirwadInformatia\Core\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use SaiAshirwadInformatia\Core\Database\Factories\MediaFactory;
use SaiAshirwadInformatia\Core\Models\Traits\HasHash;

/**
 * App\Models\Media
 *
 * @property int $id
 * @property int $mime_id
 * @property int|null $company_id
 * @property int|null $project_id
 * @property string $name
 * @property string $path
 * @property string $extension
 * @property int $size
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Company|null $company
 * @property-read \App\Models\Mime|null $mime
 * @property-read \App\Models\Project|null $project
 * @method static \Database\Factories\MediaFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|Media newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Media newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Media query()
 * @method static \Illuminate\Database\Eloquent\Builder|Media whereCompanyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Media whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Media whereExtension($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Media whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Media whereMimeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Media whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Media wherePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Media whereProjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Media whereSize($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Media whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Media extends Model
{
    use HasFactory;
    use HasHash;

    protected $fillable = ['name', 'path', 'size', 'extension', 'mime_id'];

    protected $casts = [
        'size' => 'integer'
    ];

    public function mime(): BelongsTo
    {
        return $this->belongsTo(config('core.models.mime'));
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(config('core.models.company'));
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(config('core.models.project'));
    }

    protected static function newFactory()
    {
        return resolve(MediaFactory::class);
    }

    public function scopeSearch($query, string $term = ''): \Illuminate\Database\Eloquent\Builder
    {
        $term = trim($term);
        if ($term === '') {
            return $query;
        }
        return $query->where(
            fn($query) => $query
                ->where('name', 'like', '%' . $term . '%')
                ->orWhere('extension', 'like', '%' . $term . '%')
        );
    }

}
