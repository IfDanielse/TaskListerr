<?php

namespace App\View\Components\Dashboard;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Project;

class ActiveProjectsCard extends Component
{
    /**
     * Create a new component instance.
     */
    public $projects;
    public function __construct()
    {

        $this->projects = Project::where('user_id', auth()->id())->where('status', 'active')->get();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.dashboard.active-projects-card', [
            'projects' => $this->projects,
        ]);
    }
}
