<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Payment::with('client', 'project');
        if ($mode = $request->get('mode')) {
            $query->where('mode', $mode);
        }
        if ($q = $request->get('q')) {
            $query->where('code', 'like', "%{$q}%")->orWhere('reference', 'like', "%{$q}%");
        }
        $payments = $query->latest()->paginate(15)->withQueryString();

        $totalProjectVal = (float) Project::sum('amount');
        $totalReceived = (float) Payment::where('status', 'Confirmed')->sum('amount');
        $outstanding = max(0, $totalProjectVal - $totalReceived);

        return view('payments.index', compact('payments', 'totalProjectVal', 'totalReceived', 'outstanding'));
    }

    public function create(): View
    {
        $projects = Project::with('client', 'payments')->orderBy('name')->get();
        $nextCode = 'PAY-' . (1000 + Payment::count() + 1);

        return view('payments.form', compact('projects', 'nextCode'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_date' => ['required', 'date'],
            'mode' => ['required', 'string'],
            'reference' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);
        $project = Project::findOrFail($data['project_id']);

        Payment::create([
            'code' => 'PAY-' . (1000 + Payment::count() + 1),
            'client_id' => $project->client_id,
            'project_id' => $project->id,
            'amount' => $data['amount'],
            'payment_date' => $data['payment_date'],
            'due_date' => $data['payment_date'],
            'mode' => $data['mode'],
            'reference' => $data['reference'],
            'status' => 'Confirmed',
            'notes' => $data['notes'],
        ]);

        return redirect()->route('payments.index')->with('success', 'Payment recorded.');
    }

    public function outstanding(): View
    {
        $projects = Project::with('client', 'payments')->get()->map(function ($p) {
            return ['project' => $p, 'fin' => $p->financials()];
        })->filter(fn ($row) => $row['fin']['remaining_balance'] > 0);

        return view('payments.outstanding', compact('projects'));
    }
}
