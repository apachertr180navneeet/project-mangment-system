<?php

namespace App\Http\Controllers;

use App\Models\Milestone;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MilestoneController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = Milestone::with('project')->withCount('modules');
        if ($q = $request->get('q')) {
            $query->where(fn ($w) => $w->where('title', 'like', "%{$q}%")->orWhere('code', 'like', "%{$q}%"));
        }
        if ($pid = $request->get('project_id')) {
            $query->where('project_id', $pid);
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $milestones = $query->orderBy('due_date')->latest('id')->get();
        $projects = Project::orderBy('name')->get();
        $stats = [
            'total' => Milestone::count(),
            'pending' => Milestone::where('status', 'Pending')->count(),
            'completed' => Milestone::where('status', 'Completed')->count(),
            'amount' => (float) Milestone::sum('amount'),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'tableHtml' => view('milestones.partials.table', compact('milestones'))->render(),
                'stats' => $stats,
                'total' => $milestones->count(),
            ]);
        }

        return view('milestones.index', compact('milestones', 'projects', 'stats'));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $data = $this->validated($request);
        $data['code'] = 'MS-' . str_pad((string) ((Milestone::withTrashed()->max('id') ?? 0) + 1), 3, '0', STR_PAD_LEFT);
        $data['status'] = $data['status'] ?? 'Pending';

        $milestone = Milestone::create($data);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Milestone created successfully.',
                'milestone' => $milestone,
            ]);
        }

        return redirect()->route('milestones.index')->with('success', 'Milestone added.');
    }

    public function update(Request $request, Milestone $milestone): RedirectResponse|JsonResponse
    {
        $milestone->update($this->validated($request));

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Milestone updated successfully.',
                'milestone' => $milestone,
            ]);
        }

        return redirect()->route('milestones.index')->with('success', 'Milestone updated.');
    }

    public function complete(Request $request, Milestone $milestone): RedirectResponse|JsonResponse
    {
        $milestone->update(['status' => 'Completed']);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "{$milestone->code} marked as Completed.",
            ]);
        }

        return back()->with('success', 'Milestone marked completed.');
    }

    public function destroy(Request $request, Milestone $milestone): RedirectResponse|JsonResponse
    {
        $milestone->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Milestone deleted successfully.',
            ]);
        }

        return redirect()->route('milestones.index')->with('success', 'Milestone deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'title' => ['required', 'string', 'max:255'],
            'due_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0'],
            'status' => ['sometimes', 'in:Pending,Completed'],
        ]);
    }
}
