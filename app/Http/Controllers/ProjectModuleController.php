<?php

namespace App\Http\Controllers;

use App\Models\Milestone;
use App\Models\Project;
use App\Models\ProjectModule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectModuleController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = ProjectModule::with(['project', 'milestone'])->withCount('tasks');
        if ($pid = $request->get('project_id')) {
            $query->where('project_id', $pid);
        }
        if ($mid = $request->get('milestone_id')) {
            $query->where('milestone_id', $mid);
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        if ($q = $request->get('q')) {
            $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('code', 'like', "%{$q}%"));
        }

        $viewMode = $request->get('view', 'grouped') === 'list' ? 'list' : 'grouped';
        $allFiltered = (clone $query)->orderBy('milestone_id')->orderBy('id')->get();
        $groupedModules = $allFiltered->groupBy(fn ($m) => $m->milestone_id ?: 'unassigned');
        $modules = $query->latest()->paginate(12)->withQueryString();

        $projects = Project::orderBy('name')->get();
        $milestones = Milestone::with('project')->orderBy('due_date')->get();
        $stats = [
            'total' => ProjectModule::count(),
            'in_progress' => ProjectModule::whereIn('status', ['In Progress', 'Testing', 'Client Review'])->count(),
            'completed' => ProjectModule::where('status', 'Completed')->count(),
            'budget' => (float) ProjectModule::sum('budget'),
        ];

        $partial = $viewMode === 'list'
            ? view('modules.partials.table', compact('modules'))->render()
            : view('modules.partials.grouped', compact('groupedModules'))->render();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'tableHtml' => $partial,
                'stats' => $stats,
                'total' => $allFiltered->count(),
            ]);
        }

        return view('modules.index', compact('modules', 'groupedModules', 'viewMode', 'projects', 'milestones', 'stats'));
    }

    public function create(Request $request): View
    {
        $projects = Project::orderBy('name')->get();
        $milestones = Milestone::with('project')->orderBy('due_date')->get();
        $nextCode = 'MOD-' . str_pad((string) ((ProjectModule::withTrashed()->max('id') ?? 0) + 1), 3, '0', STR_PAD_LEFT);

        return view('modules.form', [
            'module' => null,
            'projects' => $projects,
            'milestones' => $milestones,
            'nextCode' => $nextCode,
            'prefillProjectId' => $request->get('project_id'),
            'prefillMilestoneId' => $request->get('milestone_id'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['code'] = 'MOD-' . str_pad((string) ((ProjectModule::withTrashed()->max('id') ?? 0) + 1), 3, '0', STR_PAD_LEFT);
        ProjectModule::create($data);

        return redirect()->route('modules.index')->with('success', 'Module created.');
    }

    public function edit(ProjectModule $module): View
    {
        $projects = Project::orderBy('name')->get();
        $milestones = Milestone::with('project')->orderBy('due_date')->get();

        return view('modules.form', [
            'module' => $module,
            'projects' => $projects,
            'milestones' => $milestones,
            'nextCode' => $module->code,
        ]);
    }

    public function update(Request $request, ProjectModule $module): RedirectResponse
    {
        $module->update($this->validated($request));

        return redirect()->route('modules.index')->with('success', 'Module updated.');
    }

    public function updateStatus(Request $request, ProjectModule $module): JsonResponse
    {
        $status = $request->validate([
            'status' => ['required', 'in:Planning,In Progress,Testing,Client Review,Completed'],
        ])['status'];

        $module->update([
            'status' => $status,
            'progress' => $status === 'Completed' ? 100 : $module->progress,
        ]);

        return response()->json([
            'success' => true,
            'message' => "{$module->code} marked as {$status}.",
        ]);
    }

    public function destroy(Request $request, ProjectModule $module): RedirectResponse|JsonResponse
    {
        $module->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Module deleted successfully.',
            ]);
        }

        return redirect()->route('modules.index')->with('success', 'Module deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'milestone_id' => ['nullable', 'exists:milestones,id'],
            'name' => ['required', 'string', 'max:255'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'deadline' => ['nullable', 'date'],
            'priority' => ['required', 'string'],
            'progress' => ['required', 'integer', 'min:0', 'max:100'],
            'status' => ['required', 'string'],
            'description' => ['nullable', 'string'],
        ]);
    }
}
