<?php

namespace SaiAshirwadInformatia\Importer\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * SaiAshirwadInformatia\Importer\Models\ImportRow
 *
 * @method static \Database\Factories\ImportRowFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|ImportRow newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ImportRow newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ImportRow query()
 *
 * @property int $id
 * @property int|null $import_id
 * @property int $row_number
 * @property mixed $contents
 * @property mixed|null $errors
 * @property int|null $has_errors
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @method static \Illuminate\Database\Eloquent\Builder|ImportRow whereContents($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ImportRow whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ImportRow whereErrors($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ImportRow whereHasErrors($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ImportRow whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ImportRow whereImportId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ImportRow whereRowNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ImportRow whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 */
class ImportRow extends Model
{
    use HasFactory;

    public function import(): BelongsTo
    {
        return $this->belongsTo(Import::class);
    }

    public function scopeSearch(Builder $builder, string $term = '')
    {
        $term = trim($term);

        $builder->when(
            $term !== '',
            fn ($q) => $q->where(
                fn ($q) => $q->where('row_number', 'like', "%{$term}%")
                    ->orWhere('has_errors', 'like', "%{$term}%")
                    ->orWhere('errors', 'like', "%{$term}%")
                    ->orWhere('contents', 'like', "%{$term}%")
            )
        );
    }
}
