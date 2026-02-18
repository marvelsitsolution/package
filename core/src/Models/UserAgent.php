<?php

namespace SaiAshirwadInformatia\Core\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use SaiAshirwadInformatia\Core\Database\Factories\UserAgentFactory;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * SaiAshirwadInformatia\Core\Models\UserAgent
 *
 * @property int $id
 * @property string $user_agent
 * @property string|null $browser
 * @property string|null $browser_version
 * @property string|null $platform
 * @property string|null $platform_version
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \SaiAshirwadInformatia\Core\Database\Factories\UserAgentFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|UserAgent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserAgent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserAgent query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserAgent whereBrowser($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAgent whereBrowserVersion($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAgent whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAgent whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAgent wherePlatform($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAgent wherePlatformVersion($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAgent whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserAgent whereUserAgent($value)
 * @mixin \Eloquent
 */
class UserAgent extends Model
{
    use HasFactory;
    use LogsActivity;

    protected $fillable = [
        'user_agent', 'browser', 'browser_version', 'platform', 'platform_version'
    ];

    public function scopeSearch(Builder $builder, string $term = ''): Builder|\Illuminate\Database\Query\Builder
    {
        $term = trim($term);
        if (empty($term)) {
            return $builder;
        }
        return $builder->whereAny([
            'browser', 'browser_version', 'platform', 'platform_version'
        ], 'like', '%' . $term . '%');
    }

    protected static function newFactory()
    {
        return resolve(UserAgentFactory::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('user-agents')
            ->logFillable();
    }
}
