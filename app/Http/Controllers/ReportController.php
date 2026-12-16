<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Project;
use App\Models\Quotation;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function business(): View
    {
        $leads = Lead::all();
        $quotations = Quotation::all();
        $quotedVal = $quotations->sum(fn ($q) => $q->calculateTotals()['grand_total']);
        $approvedVal = $quotations->where('status', 'Approved')->sum(fn ($q) => $q->calculateTotals()['grand_total']);

        return view('reports.business', compact('leads', 'quotations', 'quotedVal', 'approvedVal'));
    }

    public function projects(): View
    {
        $projects = Project::with('tasks')->get();

        return view('reports.projects', compact('projects'));
    }

    public function financial(): View
    {
        $projects = Project::with('payments', 'expenses')->get()->map(fn ($p) => [
            'project' => $p,
            'fin' => $p->financials(),
        ]);

        return view('reports.financial', compact('projects'));
    }
}
