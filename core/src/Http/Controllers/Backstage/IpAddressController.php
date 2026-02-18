<?php

namespace SaiAshirwadInformatia\Core\Http\Controllers\Backstage;

use SaiAshirwadInformatia\Core\Http\Controllers\Controller;
use SaiAshirwadInformatia\Core\Models\IpAddress;

class IpAddressController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(config('core.models.ip_address'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (view()->exists('backstage.ip-addresses.index')) {
            return view('backstage.ip-addresses.index');
        }
        return view('core::backstage.ip-addresses.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(IpAddress|\App\Models\IpAddress $ip_address)
    {
        $disabled = true;
        if (view()->exists('backstage.ip-addresses.show')) {
            return view('backstage.ip-addresses.show', compact('ip_address', 'disabled'));
        }
        return view('core::backstage.ip-addresses.show', compact('ip_address', 'disabled'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(IpAddress|\App\Models\IpAddress $ip_address)
    {
        $ip_address->delete();

        session()->flash('success', 'Ip Address deleted successfully');

        if (request()->expectsJson()) {
            return response()->json(['status' => 'success']);
        }

        return redirect()->route('core::backstage.ip-addresses.index');
    }
}
