<?php

namespace SaiAshirwadInformatia\Core\Http\Controllers\Backstage;


use SaiAshirwadInformatia\Core\Http\Controllers\Controller;
use SaiAshirwadInformatia\Core\Models\Project;

class ProjectController extends Controller
{

    public function __construct()
    {
        $this->authorizeResource(config('core.models.project'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (view()->exists('backstage.projects.index')) {
            return view('backstage.projects.index');
        }
        return view('core::backstage.projects.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $projectModelClass = config('core.models.project');
        $project = new $projectModelClass();
        if (view()->exists('backstage.projects.create')) {
            return view('backstage.projects.create', compact('project'));
        }
        return view('core::backstage.projects.create', compact('project'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Project|\App\Models\Project $project)
    {
        $disabled = true;
        if (view()->exists('backstage.projects.show')) {
            return view('backstage.projects.show', compact('project', 'disabled'));
        }
        return view('core::backstage.projects.show', compact('project', 'disabled'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project|\App\Models\Project $project)
    {
        if (view()->exists('backstage.projects.edit')) {
            return view('backstage.projects.edit', compact('project'));
        }
        return view('core::backstage.projects.edit', compact('project'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project|\App\Models\Project $project)
    {
        $project->delete();

        session()->flash('success', 'Project deleted successfully');

        if (request()->expectsJson()) {
            return response()->json(['status' => 'success']);
        }

        return to_route('backstage.projects.index');
    }

    public function activate(Project|\App\Models\Project $project)
    {
        session()->flash('success', 'Project activated - ' . $project->name);

        return to_route('backstage.projects.show', $project);
    }

    public function toggle(Project|\App\Models\Project $project)
    {
        if (!auth()->user()->isSuperAdmin()) {
            abort(403);
        }
        if ($project->closed_at) {
            $project->closed_at = null;
            session()->flash('success', 'Project resume data for uploading');
        } else {
            $project->closed_at = now();
            session()->flash('success', 'Project stopped from data uploading');
        }

        $project->save();

        return to_route('backstage.projects.index');
    }
}
