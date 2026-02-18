<?php

namespace SaiAshirwadInformatia\Core\Http\Controllers\Backstage;

use SaiAshirwadInformatia\Core\Http\Controllers\Controller;
use SaiAshirwadInformatia\Core\Models\Mime;

class MimeController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(config('core.models.mime'));
    }

    public function index()
    {
        if (view()->exists('backstage.mime.index')) {
            return view('backstage.mime.index');
        }
        return view('core::backstage.mime.index');
    }

    public function create()
    {
        $mime = new Mime();
        if (view()->exists('backstage.mime.create')) {
            return view('backstage.mime.create', compact('mime'));
        }
        return view('core::backstage.mime.create', compact('mime'));
    }

    public function edit(Mime $mime)
    {
        if (view()->exists('backstage.mime.edit')) {
            return view('backstage.mime.edit', compact('mime'));
        }
        return view('core::backstage.mime.edit', compact('mime'));
    }
}
