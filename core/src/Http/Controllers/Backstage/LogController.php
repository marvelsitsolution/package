<?php

namespace SaiAshirwadInformatia\Core\Http\Controllers\Backstage;

use SaiAshirwadInformatia\Core\Models\Project;

class LogController
{
    public function index(string $log_name)
    {
        return view('core::backstage.logs.index', compact('log_name'));
    }

    public function project(Project|\App\Models\Project $project, string $log_name)
    {
        return view('core::backstage.logs.project', compact('project', 'log_name'));
    }
}
