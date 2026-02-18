<?php

namespace SaiAshirwadInformatia\Core\Models\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Lab404\Impersonate\Models\Impersonate;
use SaiAshirwadInformatia\Core\Enums\Role;
use SaiAshirwadInformatia\Core\Models\Group;
use SaiAshirwadInformatia\Core\Models\LoginLog;

/**
 * @property int|null $group_id
 * @property-read Group|null $group
 * @property-read Collection<int, \App\Models\Project> $projects
 * @property-read int|null $projects_count
 * @property-read Collection<int, \App\Models\LoginLog> $loginLogs
 * @property-read int|null $login_logs_count
 * @property-read \App\Models\LoginLog|null $recentLogin
 * @method static Builder search(string $term = '')
 */
trait BaseUser
{
    use Impersonate;

    public function recentLogin(): HasOne
    {
        return $this->hasOne(LoginLog::class)->latest()->limit(1);
    }

    public function loginLogs(): HasMany
    {
        return $this->hasMany(LoginLog::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(config('core.models.group'));
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(config('core.models.project'))->withTimestamps();
    }

    public function isSuperAdmin(): bool
    {
        return str_ends_with($this->email, '@saiashirwad.com');
    }

    public function isAdmin(): bool
    {
        return $this->isSuperAdmin() || in_array($this->role, [Role::Super_admin, Role::Admin]);
    }

    public function scopeSearch(Builder $builder, string $term = ''): void
    {
        $term = trim($term);
        $builder->when(
            $term !== '',
            fn($q) => $q->where('name', 'like', '%' . $term . '%')
                ->orWhere('email', 'like', '%' . $term . '%')
        );
    }

    public function canImpersonate(): bool
    {
        return $this->isSuperAdmin();
    }

    public function canBeImpersonated(): bool
    {
        return !$this->isSuperAdmin();
    }
}
