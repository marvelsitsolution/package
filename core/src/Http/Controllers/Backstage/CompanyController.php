<?php

namespace SaiAshirwadInformatia\Core\Http\Controllers\Backstage;

use SaiAshirwadInformatia\Core\Http\Controllers\Controller;
use SaiAshirwadInformatia\Core\Models\Company;

class CompanyController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(config('core.models.company'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (view()->exists('backstage.companies.index')) {
            return view('backstage.companies.index');
        }
        return view('core::backstage.companies.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $companyModelClass = config('core.models.company');
        $company = new $companyModelClass();
        if (view()->exists('backstage.companies.create')) {
            return view('backstage.companies.create', compact('company'));
        }
        return view('core::backstage.companies.create', compact('company'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Company|\App\Models\Company $company)
    {
        $disabled = true;
        if (view()->exists('backstage.companies.show')) {
            return view('backstage.companies.show', compact('company', 'disabled'));
        }
        return view('core::backstage.companies.show', compact('company', 'disabled'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Company|\App\Models\Company $company)
    {
        if (view()->exists('backstage.companies.edit')) {
            return view('backstage.companies.edit', compact('company'));
        }
        return view('core::backstage.companies.edit', compact('company'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Company|\App\Models\Company $company)
    {
        $company->delete();

        session()->flash('success', 'Company deleted successfully');

        if (request()->expectsJson()) {
            return response()->json(['status' => 'success']);
        }

        return redirect()->route('core::backstage.companies.index');
    }
}
