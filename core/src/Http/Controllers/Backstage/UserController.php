<?php

namespace SaiAshirwadInformatia\Core\Http\Controllers\Backstage;

use Illuminate\Routing\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class UserController extends Controller
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function __construct()
    {
        $this->authorizeResource(config('core.models.user'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (view()->exists('backstage.users.index')) {
            return view('backstage.users.index');
        }
        return view('core::backstage.users.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $userModelClass = config('core.models.user');
        $user = new $userModelClass();
        if (view()->exists('backstage.users.create')) {
            return view('backstage.users.create', compact('user'));
        }
        return view('core::backstage.users.create', compact('user'));
    }

    /**
     * Display the specified resource.
     *
     */
    public function show(\App\Models\User $user)
    {
        if (view()->exists('backstage.users.show')) {
            return view('backstage.users.show', compact('user'));
        }
        return view('core::backstage.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(\App\Models\User $user)
    {
        if (view()->exists('backstage.users.edit')) {
            return view('backstage.users.edit', compact('user'));
        }
        return view('core::backstage.users.edit', compact('user'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\User $user)
    {
        $user->delete();
        session()->flash('success', 'User Deleted Successfully!');

        if (request()->expectsJson()) {
            return response()->json(['status' => 'success']);
        }

        return to_route('backstage.users.index');
    }
}
