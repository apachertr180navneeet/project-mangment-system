<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Project;
use App\Models\Quotation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function business(Request $request): View
    {
        $from = $request->get('from');
        $to = $request->get('to');

        $leadsQuery = Lead::query();
        $quotationsQuery = Quotation::with('client');

        if ($from) {
            $leadsQuery->whereDate('created_at', '>=', $from);
            $quotationsQuery->whereDate('quotation_date', '>=', $from);
        }
        if ($to) {
            $leadsQuery->whereDate('created_at', '<=', $to);
            $quotationsQuery->whereDate('quotation_date', '<=', $to);
        }

        $leads = $leadsQuery->get();
        $quotations = $quotationsQuery->latest('id')->get();

        $quotedVal = $quotations->sum(fn ($q) => $q->calculateTotals()['grand_total']);
        $approvedVal = $quotations->where('status', 'Approved')->sum(fn ($q) => $q->calculateTotals()['grand_total']);
        $convertedCount = $leads->where('status', 'Converted')->count();
        $conversionRate = $leads->count() > 0 ? round(($convertedCount / $leads->count()) * 100, 1) : 0;

        return view('reports.business', compact(
            'leads',
            'quotations',
            'quotedVal',
            'approvedVal',
            'convertedCount',
            'conversionRate',
            'from',
            'to'
        ));
    }

    public function projects(Request $request): View|JsonResponse
    {
        $search = trim((string) $request->get('q', ''));
        $status = $request->get('status', '');

        $allProjects = Project::with('client', 'tasks', 'milestones')->get();

        $totalTasks = $allProjects->sum(fn ($p) => $p->tasks->count());
        $doneTasks = $allProjects->sum(fn ($p) => $p->tasks->whereIn('status', ['Done', 'Completed'])->count());

        $stats = [
            'total' => $allProjects->count(),
            'active' => $allProjects->whereNotIn('status', ['Completed', 'Cancelled'])->count(),
            'completed' => $allProjects->where('status', 'Completed')->count(),
            'task_rate' => $totalTasks > 0 ? round(($doneTasks / $totalTasks) * 100) : 0,
        ];

        $projects = $allProjects->filter(function ($p) use ($search, $status) {
            if ($status !== '' && $p->status !== $status) {
                return false;
            }
            if ($search !== '') {
                $needle = mb_strtolower($search);
                $clientName = mb_strtolower((string) ($p->client->company ?? $p->client->name ?? ''));
                return str_contains(mb_strtolower((string) $p->name), $needle)
                    || str_contains(mb_strtolower((string) $p->code), $needle)
                    || str_contains($clientName, $needle);
            }
            return true;
        });

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'tableHtml' => view('reports.partials.projects-table', compact('projects'))->render(),
                'stats' => $stats,
            ]);
        }

        return view('reports.projects', compact('projects', 'stats', 'search', 'status'));
    }

    public function financial(Request $request): View|JsonResponse
    {
        $search = trim((string) $request->get('q', ''));

        $allRows = Project::with('client', 'payments', 'expenses')->get()->map(fn ($p) => [
            'project' => $p,
            'fin' => $p->financials(),
        ]);

        $totals = [
            'contract' => $allRows->sum(fn ($r) => $r['fin']['total_amount']),
            'collected' => $allRows->sum(fn ($r) => $r['fin']['confirmed_payments']),
            'outstanding' => $allRows->sum(fn ($r) => $r['fin']['remaining_balance']),
            'expenses' => $allRows->sum(fn ($r) => $r['fin']['total_expenses']),
            'profit' => $allRows->sum(fn ($r) => $r['fin']['profit']),
        ];

        $projects = $allRows->filter(function ($row) use ($search) {
            if ($search === '') {
                return true;
            }
            $needle = mb_strtolower($search);
            $p = $row['project'];
            $clientName = mb_strtolower((string) ($p->client->company ?? $p->client->name ?? ''));
            return str_contains(mb_strtolower((string) $p->name), $needle)
                || str_contains(mb_strtolower((string) $p->code), $needle)
                || str_contains($clientName, $needle);
        });

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'tableHtml' => view('reports.partials.financial-table', compact('projects'))->render(),
                'totals' => $totals,
            ]);
        }

        return view('reports.financial', compact('projects', 'totals', 'search'));
    }
}
