<?php

namespace SaiAshirwadInformatia\Core\Http\Controllers\Backstage;

use App\Models\User;
use SaiAshirwadInformatia\Core\Http\Controllers\Controller;

class LoginLogsController extends Controller
{

    public function __construct()
    {
        $this->authorizeResource(config('core.models.user'));
    }

    /**
     * Display a listing of the resource.
     *
     */
    public function index(User $user)
    {
        return view('core::backstage.users.login-logs', compact('user'));
    }

    public function failedLogins()
    {
        $this->authorize('create', config('core.models.user'));
        return view('core::backstage.users.failed-logins');
    }

    public function lockoutLogins()
    {
        $this->authorize('create', config('core.models.user'));
        return view('core::backstage.users.lockout-logins');
    }
}
