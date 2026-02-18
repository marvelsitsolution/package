<?php

namespace SaiAshirwadInformatia\Core\Http\Controllers;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use SaiAshirwadInformatia\Core\Events\UserActivated;
use SaiAshirwadInformatia\Core\Mails\AccountActivatedMail;

class ActivationController extends Controller
{
    public function index(string $token)
    {
        try {
            $userModelClass = config('core.models.user');
            $email = $userModelClass::where('ott', decrypt(base64_decode($token)))->value('email');
        } catch (DecryptException|ModelNotFoundException $e) {
            abort(404, 'Invalid URL');
        }
        return view('core::auth.user-welcome', compact('token', 'email'));
    }

    public function store(Request $request, string $token)
    {
        $data = $request->validate([
            'password' => 'required|confirmed'
        ]);
        try {
            $userModelClass = config('core.models.user');
            $user = $userModelClass::where('ott', decrypt(base64_decode($token)))->first();
        } catch (DecryptException|ModelNotFoundException $e) {
            abort(404, 'Invalid URL');
        }
        $user->password = Hash::make($data['password']);
        $user->ott = null;
        $user->save();

        Session::regenerate(true);
        Auth::login($user);

        $accountActivatedMail = config('core.mails.account_activated');
        Mail::to($user)->send(new $accountActivatedMail($user));
        event(new UserActivated($user));

        return to_route(config('core.authenticated_redirect_to'));

    }
}
