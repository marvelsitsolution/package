<?php

namespace SaiAshirwadInformatia\Core\Services;

use Laravel\Jetstream\Agent;
use SaiAshirwadInformatia\Core\Models\UserAgent;


class UserAgentService
{
    public static function resolve(): UserAgent|null
    {
        $userAgent = request()->userAgent();
        if (blank($userAgent)) {
            return null;
        }
        $userAgentModelClass = config('core.models.user_agent');

        $userAgentObject = $userAgentModelClass::firstWhere('user_agent', $userAgent);
        if ($userAgentObject) {
            return $userAgentObject;
        }

        $agent = new Agent();
        $agent->setUserAgent($userAgent);
        return $userAgentModelClass::create([
            'user_agent' => $userAgent,
            'browser' => $agent->browser(),
            'browser_version' => $agent->browser() ? $agent->version($agent->browser()) : null,
            'platform' => $agent->platform(),
            'platform_version' => $agent->platform() ? $agent->version($agent->platform()) : null,
        ]);
    }
}
