<?php

namespace SaiAshirwadInformatia\Core\Http\Controllers\Backstage;

use SaiAshirwadInformatia\Core\Http\Controllers\Controller;
use SaiAshirwadInformatia\Core\Models\Industry;

class IndustryController extends Controller
{

    public function __construct()
    {
        $this->authorizeResource(config('core.models.industry'));
    }

    /**
     * Display a listing of the resource.
     *
     */
    public function index()
    {
        if (view()->exists('backstage.industries.index')) {
            return view('backstage.industries.index');
        }
        return view('core::backstage.industries.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     */
    public function create()
    {
        $industryModelClass = config('core.models.industry');
        $industry = new $industryModelClass();
        if (view()->exists('backstage.industries.create')) {
            return view('backstage.industries.create', compact('industry'));
        }
        return view('core::backstage.industries.create', compact('industry'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Industry|\App\Models\Industry $industry)
    {
        $disabled = true;
        if (view()->exists('backstage.industries.show')) {
            return view('backstage.industries.show', compact('industry', 'disabled'));
        }
        return view('core::backstage.industries.show', compact('industry', 'disabled'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Industry|\App\Models\Industry $industry)
    {
        if (view()->exists('backstage.industries.edit')) {
            return view('backstage.industries.edit', compact('industry'));
        }
        return view('core::backstage.industries.edit', compact('industry'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Industry|\App\Models\Industry $industry)
    {
        $industry->delete();

        session()->flash('success', 'Industry deleted successfully');

        if (request()->expectsJson()) {
            return response()->json(['status' => 'success']);
        }

        return to_route('backstage.industries.index');
    }
}
