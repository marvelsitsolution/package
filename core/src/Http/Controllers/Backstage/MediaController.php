<?php

namespace SaiAshirwadInformatia\Core\Http\Controllers\Backstage;

use SaiAshirwadInformatia\Core\Http\Controllers\Controller;
use SaiAshirwadInformatia\Core\Models\Media;

class MediaController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(config('core.models.media'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (view()->exists('backstage.media.index')) {
            return view('backstage.media.index');
        }
        return view('core::backstage.media.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Media|\App\Models\Media $media)
    {
        $disabled = true;
        if (view()->exists('backstage.media.show')) {
            return view('backstage.media.show', compact('media', 'disabled'));
        }
        return view('core::backstage.media.show', compact('media', 'disabled'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Media|\App\Models\Media $media)
    {
        $media->delete();

        session()->flash('success', 'Media deleted successfully');

        if (request()->expectsJson()) {
            return response()->json(['status' => 'success']);
        }

        return redirect()->route('core::backstage.media.index');
    }
}
