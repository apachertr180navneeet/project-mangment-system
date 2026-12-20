<?php

namespace App\Http\Controllers;

use App\Models\Milestone;
use App\Models\Project;
use App\Models\ProjectAddon;
use App\Models\ProjectModule;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectAddonController extends Controller
{
    private array $activeStatuses = ['Approved', 'In Progress', 'Completed'];

    public function index(Request $request): View|JsonResponse
    {
        $query = ProjectAddon::with(['project', 'milestone', 'module']);
        if ($q = $request->get('q')) {
            $query->where(fn ($w) => $w->where('title', 'like', "%{$q}%")->orWhere('code', 'like', "%{$q}%"));
        }
        if ($pid = $request->get('project_id')) {
            $query->where('project_id', $pid);
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $addons = $query->latest('addon_date')->latest('id')->paginate(12)->withQueryString();
        $projects = Project::orderBy('name')->get();
        $milestones = Milestone::orderBy('due_date')->get();

        $stats = [
            'total' => ProjectAddon::count(),
            'approved' => ProjectAddon::whereIn('status', $this->activeStatuses)->count(),
            'revenue' => (float) ProjectAddon::whereIn('status', $this->activeStatuses)->sum('amount'),
            'extra_days' => (int) ProjectAddon::whereIn('status', $this->activeStatuses)->sum('extra_days'),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'tableHtml' => view('addons.partials.table', compact('addons'))->render(),
                'stats' => $stats,
                'total' => $addons->total(),
            ]);
        }

        return view('addons.index', compact('addons', 'projects', 'milestones', 'stats'));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);
        $data['code'] = 'ADD-' . str_pad((string) ((ProjectAddon::withTrashed()->max('id') ?? 0) + 1), 3, '0', STR_PAD_LEFT);
        $data['add_to_modules'] = $request->boolean('add_to_modules', true);

        $addon = ProjectAddon::create($data);
        $this->syncProjectImpact($addon);

        return response()->json([
            'success' => true,
            'message' => "Add-on {$addon->code} saved.",
            'addon' => $addon->fresh(['project', 'module']),
        ]);
    }

    public function update(Request $request, ProjectAddon $addon): JsonResponse
    {
        $this->revertProjectImpact($addon);

        $data = $this->validated($request);
        $data['add_to_modules'] = $request->boolean('add_to_modules', $addon->add_to_modules);
        $addon->update($data);

        $this->syncProjectImpact($addon->fresh());

        return response()->json([
            'success' => true,
            'message' => "Add-on {$addon->code} updated.",
            'addon' => $addon->fresh(['project', 'module']),
        ]);
    }

    public function updateStatus(Request $request, ProjectAddon $addon): JsonResponse
    {
        $status = $request->validate([
            'status' => ['required', 'in:Proposed,Approved,In Progress,Completed,Rejected'],
        ])['status'];

        $this->revertProjectImpact($addon);
        $addon->update(['status' => $status]);
        $this->syncProjectImpact($addon->fresh());

        return response()->json([
            'success' => true,
            'message' => "{$addon->code} marked as {$status}.",
        ]);
    }

    public function destroy(ProjectAddon $addon): JsonResponse
    {
        $this->revertProjectImpact($addon);
        $addon->delete();

        return response()->json([
            'success' => true,
            'message' => 'Add-on deleted and project pricing/timeline adjusted.',
        ]);
    }

    private function syncProjectImpact(ProjectAddon $addon): void
    {
        if (! in_array($addon->status, $this->activeStatuses, true)) {
            return;
        }

        $project = $addon->project;
        if ($project && ! $addon->applied_to_project) {
            $newAmount = (float) $project->amount + (float) $addon->amount;
            $newDelivery = $project->expected_delivery
                ? Carbon::parse($project->expected_delivery)->addDays((int) $addon->extra_days)->toDateString()
                : null;

            $project->update([
                'amount' => $newAmount,
                'expected_delivery' => $newDelivery ?: $project->expected_delivery,
            ]);

            $addon->update(['applied_to_project' => true]);
        }

        if ($addon->add_to_modules && $project) {
            if (! $addon->project_module_id) {
                $module = ProjectModule::create([
                    'code' => 'MOD-' . str_pad((string) ((ProjectModule::withTrashed()->max('id') ?? 0) + 1), 3, '0', STR_PAD_LEFT),
                    'project_id' => $project->id,
                    'milestone_id' => $addon->milestone_id,
                    'is_addon' => true,
                    'name' => $addon->title,
                    'description' => $addon->description ?: ('Add-on ' . $addon->code),
                    'start_date' => $addon->addon_date,
                    'deadline' => $project->expected_delivery,
                    'priority' => 'High',
                    'budget' => $addon->amount,
                    'progress' => $addon->status === 'Completed' ? 100 : 0,
                    'status' => $addon->status === 'Completed' ? 'Completed' : ($addon->status === 'In Progress' ? 'In Progress' : 'Planning'),
                ]);
                $addon->update(['project_module_id' => $module->id]);
            } else {
                $addon->module?->update([
                    'name' => $addon->title,
                    'milestone_id' => $addon->milestone_id,
                    'budget' => $addon->amount,
                    'deadline' => $project->expected_delivery,
                    'is_addon' => true,
                ]);
            }
        }
    }

    private function revertProjectImpact(ProjectAddon $addon): void
    {
        if (! $addon->applied_to_project) {
            return;
        }

        $project = $addon->project;
        if ($project) {
            $newAmount = max(0, (float) $project->amount - (float) $addon->amount);
            $newDelivery = $project->expected_delivery
                ? Carbon::parse($project->expected_delivery)->subDays((int) $addon->extra_days)->toDateString()
                : null;

            $project->update([
                'amount' => $newAmount,
                'expected_delivery' => $newDelivery ?: $project->expected_delivery,
            ]);
        }

        $addon->update(['applied_to_project' => false]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'milestone_id' => ['nullable', 'exists:milestones,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'amount' => ['required', 'numeric', 'min:0'],
            'extra_days' => ['required', 'integer', 'min:0', 'max:365'],
            'addon_date' => ['required', 'date'],
            'status' => ['required', 'in:Proposed,Approved,In Progress,Completed,Rejected'],
        ]);
    }
}
