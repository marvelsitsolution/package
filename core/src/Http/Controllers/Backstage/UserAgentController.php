<?php

namespace SaiAshirwadInformatia\Core\Http\Controllers\Backstage;

use SaiAshirwadInformatia\Core\Http\Controllers\Controller;
use SaiAshirwadInformatia\Core\Models\UserAgent;

class UserAgentController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(config('core.models.user_agent'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (view()->exists('backstage.user-agents.index')) {
            return view('backstage.user-agents.index');
        }
        return view('core::backstage.user-agents.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(UserAgent|\App\Models\UserAgent $user_agent)
    {
        $disabled = true;
        if (view()->exists('backstage.user-agents.show')) {
            return view('backstage.user-agents.show', compact('user_agent', 'disabled'));
        }
        return view('core::backstage.user-agents.show', compact('user_agent', 'disabled'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UserAgent|\App\Models\UserAgent $user_agent)
    {
        $user_agent->delete();

        session()->flash('success', 'UserAgent deleted successfully');

        if (request()->expectsJson()) {
            return response()->json(['status' => 'success']);
        }

        return redirect()->route('core::backstage.user-agents.index');
    }
}
