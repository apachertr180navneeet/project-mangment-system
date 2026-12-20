<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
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
        $project->load(['client', 'quotation', 'modules.milestone', 'tasks', 'milestones', 'payments', 'expenses']);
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

    public function timeline(): View
    {
        $projects = Project::with('client')->orderBy('expected_delivery')->get();

        return view('projects.timeline', compact('projects'));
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
