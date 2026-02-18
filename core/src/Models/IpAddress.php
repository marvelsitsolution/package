<?php

namespace SaiAshirwadInformatia\Core\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use SaiAshirwadInformatia\Core\Database\Factories\IpAddressFactory;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * SaiAshirwadInformatia\Core\Models\IpAddress
 *
 * @property int $id
 * @property string $ip
 * @property string|null $latitude
 * @property string|null $longitude
 * @property string|null $postal_code
 * @property string|null $city
 * @property string|null $region
 * @property string|null $state
 * @property string|null $country
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \SaiAshirwadInformatia\Core\Database\Factories\IpAddressFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|IpAddress newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|IpAddress newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|IpAddress query()
 * @method static \Illuminate\Database\Eloquent\Builder|IpAddress whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IpAddress whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IpAddress whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IpAddress whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IpAddress whereIp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IpAddress whereLatitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IpAddress whereLongitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IpAddress wherePostalCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IpAddress whereRegion($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IpAddress whereState($value)
 * @method static \Illuminate\Database\Eloquent\Builder|IpAddress whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class IpAddress extends Model
{
    use HasFactory;
    use LogsActivity;

    protected $fillable = [
        'ip', 'latitude', 'longitude', 'postal_code', 'city', 'state', 'region', 'country'
    ];

    public function scopeSearch(Builder $builder, string $term = ''): Builder
    {
        $term = trim($term);
        if ($term === '') {
            return $builder;
        }
        return $builder->where(
            fn($query) => $query
                ->where('ip', 'like', '%' . $term . '%')
                ->orWhere('latitude', 'like', '%' . $term . '%')
                ->orWhere('longitude', 'like', '%' . $term . '%')
                ->orWhere('postal_code', 'like', '%' . $term . '%')
                ->orWhere('city', 'like', '%' . $term . '%')
                ->orWhere('state', 'like', '%' . $term . '%')
                ->orWhere('region', 'like', '%' . $term . '%')
                ->orWhere('country', 'like', '%' . $term . '%')
        );
    }

    protected static function newFactory()
    {
        return resolve(IpAddressFactory::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnlyDirty()
            ->logFillable()
            ->useLogName('ip-addresses');
    }
}
