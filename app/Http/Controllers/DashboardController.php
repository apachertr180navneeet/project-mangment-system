<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Quotation;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $leads = Lead::latest()->get();
        $projects = Project::with('client', 'payments')->latest()->get();
        $quotations = Quotation::all();
        $tasks = Task::with('project')->get();
        $payments = Payment::where('status', 'Confirmed')->get();

        $totalProjectValue = (float) $projects->sum('amount');
        $paymentReceived = (float) $payments->sum('amount');
        $paymentPending = max(0, $totalProjectValue - $paymentReceived);
        $totalQuotationValue = $quotations->sum(fn ($q) => $q->calculateTotals()['grand_total']);

        $today = now()->toDateString();
        $delayedProjects = $projects->filter(fn ($p) => ! in_array($p->status, ['Completed', 'Delivered', 'Cancelled']) && $p->expected_delivery && $p->expected_delivery < $today);

        $stats = [
            'total_leads' => $leads->count(),
            'new_leads' => $leads->where('status', 'New')->count(),
            'converted_leads' => $leads->where('status', 'Converted')->count(),
            'active_projects' => $projects->whereNotIn('status', ['Completed', 'Delivered', 'Cancelled'])->count(),
            'completed_projects' => $projects->whereIn('status', ['Completed', 'Delivered'])->count(),
            'total_quotation_value' => $totalQuotationValue,
            'total_project_value' => $totalProjectValue,
            'payment_received' => $paymentReceived,
            'payment_pending' => $paymentPending,
            'pending_tasks' => $tasks->where('status', '!=', 'Done')->count(),
            'delayed_projects' => $delayedProjects->count(),
        ];

        $leadFunnel = collect(['New', 'Contacted', 'Follow-up', 'Quotation Sent', 'Converted', 'Lost'])
            ->mapWithKeys(fn ($st) => [$st => $leads->where('status', $st)->count()]);

        $projectDist = collect(['New', 'Planning', 'In Progress', 'Testing', 'Client Review', 'On Hold', 'Completed', 'Delivered'])
            ->mapWithKeys(fn ($st) => [$st => $projects->where('status', $st)->count()]);

        $taskDist = collect(['To Do', 'In Progress', 'Review', 'Done'])
            ->mapWithKeys(fn ($st) => [$st => $tasks->where('status', $st)->count()]);

        $upcomingFollowups = $leads->whereNotIn('status', ['Converted', 'Lost'])->sortBy('follow_up_date')->take(5);
        $pendingTasksList = $tasks->where('status', '!=', 'Done')->take(5);
        $upcomingPayments = $projects->map(fn ($p) => [
            'project' => $p,
            'balance' => $p->financials()['remaining_balance'],
        ])->filter(fn ($x) => $x['balance'] > 0)->take(5);

        return view('dashboard', compact(
            'stats',
            'leads',
            'projects',
            'delayedProjects',
            'upcomingFollowups',
            'pendingTasksList',
            'upcomingPayments',
            'leadFunnel',
            'projectDist',
            'taskDist'
        ));
    }

    public function search(Request $request): View
    {
        $q = trim((string) $request->get('q', ''));
        $leads = $q ? Lead::where('company', 'like', "%{$q}%")->orWhere('client_name', 'like', "%{$q}%")->orWhere('lead_code', 'like', "%{$q}%")->get() : collect();
        $clients = $q ? Client::where('company', 'like', "%{$q}%")->orWhere('name', 'like', "%{$q}%")->orWhere('code', 'like', "%{$q}%")->get() : collect();
        $projects = $q ? Project::where('name', 'like', "%{$q}%")->orWhere('code', 'like', "%{$q}%")->get() : collect();
        $quotations = $q ? Quotation::where('quotation_number', 'like', "%{$q}%")->orWhere('project_name', 'like', "%{$q}%")->get() : collect();

        return view('search', compact('q', 'leads', 'clients', 'projects', 'quotations'));
    }
}
