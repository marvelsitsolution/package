<?php

namespace SaiAshirwadInformatia\Core\Http\Controllers\Backstage;


use SaiAshirwadInformatia\Core\Models\Support;

class SupportController extends \SaiAshirwadInformatia\Core\Http\Controllers\Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('core::backstage.supports.index');
    }

    public function toggle(Support|\App\Models\Support $support)
    {
        if ($support->replied_at) {
            $support->replied_at = null;
            session()->flash('success', 'Support inquiry marked as not replied');
        } else {
            $support->replied_at = now();
            session()->flash('success', 'Support inquiry marked as replied');
        }
        $support->save();
        return to_route('backstage.supports.index');
    }
}
