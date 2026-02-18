<?php

namespace SaiAshirwadInformatia\Core\Http\Controllers\Backstage;

use SaiAshirwadInformatia\Core\Http\Controllers\Controller;
use SaiAshirwadInformatia\Core\Models\Group;

class GroupController extends Controller
{

    public function __construct()
    {
        $this->authorizeResource(config('core.models.group'));
    }

    /**
     * Display a listing of the resource.
     *
     */
    public function index()
    {
        if (view()->exists('backstage.groups.index')) {
            return view('backstage.groups.index');
        }
        return view('core::backstage.groups.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     */
    public function create()
    {
        $groupModelClass = config('core.models.group');
        $group = new $groupModelClass();
        if (view()->exists('backstage.groups.create')) {
            return view('backstage.groups.create', compact('group'));
        }
        return view('core::backstage.groups.create', compact('group'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Group|\App\Models\Group $group)
    {
        $disabled = true;
        if (view()->exists('backstage.groups.show')) {
            return view('backstage.groups.show', compact('group', 'disabled'));
        }

        return view('core::backstage.groups.show', compact('group', 'disabled'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Group|\App\Models\Group $group)
    {
        if (view()->exists('backstage.groups.edit')) {
            return view('backstage.groups.edit', compact('group'));
        }
        return view('core::backstage.groups.edit', compact('group'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Group|\App\Models\Group $group)
    {
        $group->delete();

        session()->flash('success', 'Group deleted successfully');

        if (request()->expectsJson()) {
            return response()->json(['status' => 'success']);
        }

        return to_route('backstage.groups.index');
    }
}
