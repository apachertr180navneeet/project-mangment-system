<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = Payment::with('client', 'project');
        if ($mode = $request->get('mode')) {
            $query->where('mode', $mode);
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        if ($q = $request->get('q')) {
            $query->where(fn ($w) => $w->where('code', 'like', "%{$q}%")
                ->orWhere('reference', 'like', "%{$q}%")
                ->orWhereHas('project', fn ($p) => $p->where('name', 'like', "%{$q}%"))
                ->orWhereHas('client', fn ($c) => $c->where('company', 'like', "%{$q}%")));
        }

        $payments = $query->latest('payment_date')->latest('id')->paginate(15)->withQueryString();

        $totalProjectVal = (float) Project::sum('amount');
        $totalReceived = (float) Payment::where('status', 'Confirmed')->sum('amount');
        $pendingAmount = (float) Payment::where('status', 'Pending')->sum('amount');
        $outstanding = max(0, $totalProjectVal - $totalReceived);

        $stats = [
            'project_val' => $totalProjectVal,
            'received' => $totalReceived,
            'pending' => $pendingAmount,
            'outstanding' => $outstanding,
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'tableHtml' => view('payments.partials.table', compact('payments'))->render(),
                'stats' => $stats,
                'total' => $payments->total(),
            ]);
        }

        return view('payments.index', compact('payments', 'stats'));
    }

    public function create(Request $request): View
    {
        $projects = Project::with('client', 'payments')->orderBy('name')->get();
        $nextCode = 'PAY-' . (1000 + (Payment::withTrashed()->max('id') ?? 0) + 1);

        return view('payments.create', [
            'projects' => $projects,
            'nextCode' => $nextCode,
            'prefillProjectId' => $request->get('project_id'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $project = Project::findOrFail($data['project_id']);

        Payment::create([
            'code' => 'PAY-' . (1000 + (Payment::withTrashed()->max('id') ?? 0) + 1),
            'client_id' => $project->client_id,
            'project_id' => $project->id,
            'amount' => $data['amount'],
            'payment_date' => $data['payment_date'],
            'due_date' => $data['payment_date'],
            'mode' => $data['mode'],
            'reference' => $data['reference'] ?? null,
            'status' => $data['status'] ?? 'Confirmed',
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('payments.index')->with('success', 'Payment recorded.');
    }

    public function edit(Payment $payment): View
    {
        $projects = Project::with('client', 'payments')->orderBy('name')->get();

        return view('payments.edit', compact('payment', 'projects'));
    }

    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $data = $this->validated($request);
        $project = Project::findOrFail($data['project_id']);

        $payment->update([
            'client_id' => $project->client_id,
            'project_id' => $project->id,
            'amount' => $data['amount'],
            'payment_date' => $data['payment_date'],
            'due_date' => $data['payment_date'],
            'mode' => $data['mode'],
            'reference' => $data['reference'] ?? null,
            'status' => $data['status'] ?? $payment->status,
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('payments.index')->with('success', 'Payment updated.');
    }

    public function updateStatus(Request $request, Payment $payment): JsonResponse
    {
        $status = $request->validate([
            'status' => ['required', 'in:Confirmed,Pending,Failed'],
        ])['status'];

        $payment->update(['status' => $status]);

        return response()->json([
            'success' => true,
            'message' => "{$payment->code} marked as {$status}.",
        ]);
    }

    public function destroy(Request $request, Payment $payment): RedirectResponse|JsonResponse
    {
        $payment->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Payment deleted successfully.',
            ]);
        }

        return redirect()->route('payments.index')->with('success', 'Payment deleted.');
    }

    public function outstanding(Request $request): View
    {
        $query = Project::with('client', 'payments');
        if ($q = $request->get('q')) {
            $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")
                ->orWhere('code', 'like', "%{$q}%")
                ->orWhereHas('client', fn ($c) => $c->where('company', 'like', "%{$q}%")));
        }

        $projects = $query->orderBy('expected_delivery')->get()->map(function ($p) {
            return ['project' => $p, 'fin' => $p->financials()];
        })->filter(fn ($row) => $row['fin']['remaining_balance'] > 0)->values();

        $stats = [
            'count' => $projects->count(),
            'contract' => $projects->sum(fn ($r) => $r['fin']['total_amount']),
            'paid' => $projects->sum(fn ($r) => $r['fin']['confirmed_payments']),
            'due' => $projects->sum(fn ($r) => $r['fin']['remaining_balance']),
        ];

        return view('payments.outstanding', compact('projects', 'stats'));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_date' => ['required', 'date'],
            'mode' => ['required', 'string', 'max:50'],
            'reference' => ['nullable', 'string', 'max:255'],
            'status' => ['sometimes', 'in:Confirmed,Pending,Failed'],
            'notes' => ['nullable', 'string'],
        ]);
    }
}
