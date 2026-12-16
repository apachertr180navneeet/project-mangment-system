<?php

namespace App\Http\Controllers;

use App\Models\Milestone;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MilestoneController extends Controller
{
    public function index(): View
    {
        $milestones = Milestone::with('project')->latest()->get();
        $projects = Project::orderBy('name')->get();

        return view('milestones.index', compact('milestones', 'projects'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'title' => ['required', 'string', 'max:255'],
            'due_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0'],
        ]);
        $data['code'] = 'MLS-' . str_pad((string) (Milestone::count() + 1), 3, '0', STR_PAD_LEFT);
        $data['status'] = 'Pending';

        Milestone::create($data);

        return redirect()->route('milestones.index')->with('success', 'Milestone added.');
    }

    public function complete(Milestone $milestone): RedirectResponse
    {
        $milestone->update(['status' => 'Completed']);

        return back()->with('success', 'Milestone marked completed.');
    }
}
