<?php

namespace SaiAshirwadInformatia\Core\Models;

use Illuminate\Database\Eloquent\Builder;

/**
 * @method static Builder search(string $term, ?string $model, ?string $column)
 */
class Activity extends \Spatie\Activitylog\Models\Activity
{
    public function scopeSearch(Builder $builder, string $term, ?string $model, ?string $column,): Builder
    {
        $term = trim($term);
        if (empty($term)) {
            return $builder;
        }

        if ($model && $column) {
            $builder->where(
                fn($q) => $q->where('properties', 'like', '%' . $term . '%')
                    ->orWhereHasMorph('subject', $model, fn($q) => $q->where($column, 'like', '%' . $term . '%'))
            );
        } else {
            $builder->where('properties', 'like', '%' . $term . '%');
        }
        
        return $builder;
    }
}
