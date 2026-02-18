<?php

namespace SaiAshirwadInformatia\Core\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use SaiAshirwadInformatia\Core\Database\Factories\LoginLogFactory;
use SaiAshirwadInformatia\Core\Enums\LoginStatus;

class LoginLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'ip_address_id', 'user_agent_id', 'status', 'email'
    ];

    protected $casts = [
        'status' => LoginStatus::class
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(config('core.models.user'));
    }

    public function ipAddress(): BelongsTo
    {
        return $this->belongsTo(config('core.models.ip_address'));
    }

    public function userAgent(): BelongsTo
    {
        return $this->belongsTo(config('core.models.user_agent'));
    }

    public function scopeSearch(Builder $builder, string $term = ''): Builder
    {
        $term = trim($term);
        if (empty($term)) {
            return $builder;
        }

        $status = LoginStatus::tryFrom($term);
        if ($status) {
            return $builder->where('status', $status->value);
        }

        return $builder->where(
            fn($query) => $query->where('email', 'like', '%' . $term . '%')
                ->orWhereHas(
                    'user',
                    fn($query) => $query->whereAny(['name', 'email'], 'like', '%' . $term . '%')
                )
                ->orWhereHas('ipAddress', fn($query) => $query->where('ip', 'like', '%' . $term . '%'))
                ->orWhereHas(
                    'userAgent',
                    fn($query) => $query->whereAny([
                        'user_agent', 'browser', 'browser_version', 'platform', 'platform_version'
                    ], 'like', '%' . $term . '%')
                )
        );
    }

    protected static function newFactory()
    {
        return resolve(LoginLogFactory::class);
    }
}
