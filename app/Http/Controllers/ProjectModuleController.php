<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectModule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectModuleController extends Controller
{
    public function index(Request $request): View
    {
        $query = ProjectModule::with('project');
        if ($pid = $request->get('project_id')) {
            $query->where('project_id', $pid);
        }
        if ($q = $request->get('q')) {
            $query->where('name', 'like', "%{$q}%");
        }
        $modules = $query->latest()->paginate(12)->withQueryString();
        $projects = Project::orderBy('name')->get();

        return view('modules.index', compact('modules', 'projects'));
    }

    public function create(): View
    {
        $projects = Project::orderBy('name')->get();

        return view('modules.form', ['module' => null, 'projects' => $projects]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['code'] = 'MOD-' . str_pad((string) (ProjectModule::count() + 1), 3, '0', STR_PAD_LEFT);
        ProjectModule::create($data);

        return redirect()->route('modules.index')->with('success', 'Module created.');
    }

    public function edit(ProjectModule $module): View
    {
        $projects = Project::orderBy('name')->get();

        return view('modules.form', compact('module', 'projects'));
    }

    public function update(Request $request, ProjectModule $module): RedirectResponse
    {
        $module->update($this->validated($request));

        return redirect()->route('modules.index')->with('success', 'Module updated.');
    }

    public function destroy(ProjectModule $module): RedirectResponse
    {
        $module->delete();

        return redirect()->route('modules.index')->with('success', 'Module deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'name' => ['required', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'deadline' => ['nullable', 'date'],
            'priority' => ['required', 'string'],
            'progress' => ['required', 'integer', 'min:0', 'max:100'],
            'status' => ['required', 'string'],
            'description' => ['nullable', 'string'],
        ]);
    }
}
