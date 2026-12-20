<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = Project::with('client');
        if ($q = $request->get('q')) {
            $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")
                ->orWhere('code', 'like', "%{$q}%")
                ->orWhereHas('client', fn ($c) => $c->where('company', 'like', "%{$q}%")));
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        if ($priority = $request->get('priority')) {
            $query->where('priority', $priority);
        }
        $projects = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total' => Project::count(),
            'active' => Project::whereIn('status', ['New', 'Planning', 'In Progress', 'Testing', 'Client Review'])->count(),
            'completed' => Project::whereIn('status', ['Completed', 'Delivered'])->count(),
            'value' => (float) Project::sum('amount'),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'tableHtml' => view('projects.partials.table', compact('projects'))->render(),
                'stats' => $stats,
                'total' => $projects->total(),
            ]);
        }

        return view('projects.index', compact('projects', 'stats'));
    }

    public function create(): View
    {
        $clients = Client::orderBy('company')->get();
        $nextCode = 'GSG-P' . str_pad((string) ((Project::withTrashed()->max('id') ?? 0) + 1), 2, '0', STR_PAD_LEFT);

        return view('projects.form', ['project' => null, 'clients' => $clients, 'nextCode' => $nextCode]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['code'] = $request->input('code') ?: ('GSG-P' . str_pad((string) ((Project::withTrashed()->max('id') ?? 0) + 1), 2, '0', STR_PAD_LEFT));
        $project = Project::create($data);

        return redirect()->route('projects.show', $project)->with('success', 'Project created.');
    }

    public function show(Project $project): View
    {
        $project->load(['client', 'quotation', 'modules.milestone', 'tasks', 'milestones', 'payments', 'expenses', 'tests.module', 'feedbacks.module']);
        $fin = $project->financials();

        return view('projects.show', compact('project', 'fin'));
    }

    public function edit(Project $project): View
    {
        $clients = Client::orderBy('company')->get();

        return view('projects.form', ['project' => $project, 'clients' => $clients, 'nextCode' => $project->code]);
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $project->update($this->validated($request));

        return redirect()->route('projects.show', $project)->with('success', 'Project updated.');
    }

    public function updateStatus(Request $request, Project $project): JsonResponse
    {
        $status = $request->validate([
            'status' => ['required', 'in:New,Planning,In Progress,Testing,Client Review,On Hold,Completed,Delivered,Cancelled'],
        ])['status'];

        $project->update(['status' => $status]);

        return response()->json([
            'success' => true,
            'message' => "{$project->code} marked as {$status}.",
        ]);
    }

    public function destroy(Request $request, Project $project): RedirectResponse|JsonResponse
    {
        $project->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Project deleted successfully.',
            ]);
        }

        return redirect()->route('projects.index')->with('success', 'Project deleted.');
    }

    public function timeline(Request $request): View
    {
        $query = Project::with(['client', 'milestones']);
        if ($q = $request->get('q')) {
            $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")
                ->orWhere('code', 'like', "%{$q}%")
                ->orWhereHas('client', fn ($c) => $c->where('company', 'like', "%{$q}%")));
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $projects = $query->orderBy('start_date')->orderBy('expected_delivery')->get();

        $starts = $projects->map(fn ($p) => Carbon::parse($p->start_date ?: $p->created_at->toDateString()));
        $ends = $projects->map(fn ($p) => Carbon::parse($p->expected_delivery ?: ($p->start_date ?: now()->addDays(30)->toDateString())));

        $minStart = $starts->min() ? $starts->min()->copy()->startOfDay() : now()->startOfDay();
        $maxEnd = $ends->max() ? $ends->max()->copy()->startOfDay() : now()->addDays(30)->startOfDay();
        if ($maxEnd->lte($minStart)) {
            $maxEnd = $minStart->copy()->addDays(30);
        }

        $totalDays = max(1, $minStart->diffInDays($maxEnd));
        $today = now()->startOfDay();
        $todayPct = ($today->gte($minStart) && $today->lte($maxEnd))
            ? round(($minStart->diffInDays($today) / $totalDays) * 100, 2)
            : null;

        $timelineRows = $projects->map(function ($p) use ($minStart, $totalDays, $today) {
            $start = Carbon::parse($p->start_date ?: $p->created_at->toDateString())->startOfDay();
            $end = Carbon::parse($p->expected_delivery ?: $start->copy()->addDays(30)->toDateString())->startOfDay();
            if ($end->lt($start)) {
                $end = $start->copy()->addDays(1);
            }

            $offsetDays = max(0, $minStart->diffInDays($start, false));
            $durationDays = max(1, $start->diffInDays($end));
            $leftPct = min(94, round(($offsetDays / $totalDays) * 100, 2));
            $widthPct = max(6, min(100 - $leftPct, round(($durationDays / $totalDays) * 100, 2)));

            $isCompleted = in_array($p->status, ['Completed', 'Delivered'], true);
            $isOverdue = ! $isCompleted && $p->status !== 'Cancelled' && $end->lt($today);

            return [
                'project' => $p,
                'start' => $start,
                'end' => $end,
                'durationDays' => $durationDays,
                'leftPct' => $leftPct,
                'widthPct' => $widthPct,
                'isCompleted' => $isCompleted,
                'isOverdue' => $isOverdue,
            ];
        });

        $stats = [
            'total' => $timelineRows->count(),
            'active' => $timelineRows->where('isCompleted', false)->where('isOverdue', false)->count(),
            'overdue' => $timelineRows->where('isOverdue', true)->count(),
            'completed' => $timelineRows->where('isCompleted', true)->count(),
        ];

        return view('projects.timeline', compact('timelineRows', 'minStart', 'maxEnd', 'todayPct', 'stats'));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'client_id' => ['required', 'exists:clients,id'],
            'received_date' => ['nullable', 'date'],
            'approval_date' => ['nullable', 'date'],
            'start_date' => ['nullable', 'date'],
            'expected_delivery' => ['required', 'date'],
            'actual_delivery' => ['nullable', 'date'],
            'amount' => ['required', 'numeric', 'min:0'],
            'priority' => ['required', 'string'],
            'status' => ['required', 'string'],
            'progress' => ['required', 'integer', 'min:0', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);
    }
}
