<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = Invoice::with('client', 'project');
        if ($q = $request->get('q')) {
            $query->where(fn ($w) => $w->where('invoice_number', 'like', "%{$q}%")
                ->orWhereHas('client', fn ($c) => $c->where('company', 'like', "%{$q}%"))
                ->orWhereHas('project', fn ($p) => $p->where('name', 'like', "%{$q}%")));
        }
        if ($status = $request->get('status')) {
            $query->where('payment_status', $status);
        }

        $invoices = $query->latest('invoice_date')->latest('id')->paginate(15)->withQueryString();

        $allInvoices = Invoice::all();
        $stats = [
            'total' => $allInvoices->count(),
            'paid' => $allInvoices->where('payment_status', 'Paid')->count(),
            'unpaid' => $allInvoices->whereIn('payment_status', ['Unpaid', 'Partially Paid'])->count(),
            'billed' => $allInvoices->sum(fn ($inv) => $inv->calculateTotals()['grand_total']),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'tableHtml' => view('invoices.partials.table', compact('invoices'))->render(),
                'stats' => $stats,
                'total' => $invoices->total(),
            ]);
        }

        return view('invoices.index', compact('invoices', 'stats'));
    }

    public function create(): View
    {
        $clients = Client::orderBy('company')->get();
        $projects = Project::orderBy('name')->get();
        $nextNumber = 'INV-2026-' . str_pad((string) ((Invoice::withTrashed()->max('id') ?? 0) + 1), 3, '0', STR_PAD_LEFT);

        return view('invoices.form', ['invoice' => null, 'clients' => $clients, 'projects' => $projects, 'nextNumber' => $nextNumber]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->parseInvoiceRequest($request);
        $data['invoice_number'] = 'INV-2026-' . str_pad((string) ((Invoice::withTrashed()->max('id') ?? 0) + 1), 3, '0', STR_PAD_LEFT);

        $invoice = Invoice::create($data);

        return redirect()->route('invoices.preview', $invoice)->with('success', 'Invoice generated.');
    }

    public function edit(Invoice $invoice): View
    {
        $clients = Client::orderBy('company')->get();
        $projects = Project::orderBy('name')->get();

        return view('invoices.form', ['invoice' => $invoice, 'clients' => $clients, 'projects' => $projects, 'nextNumber' => $invoice->invoice_number]);
    }

    public function update(Request $request, Invoice $invoice): RedirectResponse
    {
        $invoice->update($this->parseInvoiceRequest($request));

        return redirect()->route('invoices.preview', $invoice)->with('success', 'Invoice updated.');
    }

    public function updateStatus(Request $request, Invoice $invoice): JsonResponse
    {
        $status = $request->validate([
            'payment_status' => ['required', 'in:Unpaid,Partially Paid,Paid'],
        ])['payment_status'];

        $invoice->update(['payment_status' => $status]);

        return response()->json([
            'success' => true,
            'message' => "{$invoice->invoice_number} marked as {$status}.",
        ]);
    }

    public function destroy(Request $request, Invoice $invoice): RedirectResponse|JsonResponse
    {
        $invoice->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Invoice deleted successfully.',
            ]);
        }

        return redirect()->route('invoices.index')->with('success', 'Invoice deleted.');
    }

    public function preview(Invoice $invoice): View
    {
        $invoice->load('client', 'project');

        return view('invoices.preview', compact('invoice'));
    }

    private function parseInvoiceRequest(Request $request): array
    {
        $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'project_id' => ['required', 'exists:projects,id'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['required', 'date'],
            'payment_status' => ['required', 'in:Unpaid,Partially Paid,Paid'],
        ]);

        $items = [];
        $names = $request->input('item_name');
        if (is_array($names)) {
            $qtys = $request->input('item_qty', []);
            $prices = $request->input('item_price', []);
            foreach ($names as $idx => $name) {
                if (trim((string) $name) !== '') {
                    $items[] = [
                        'name' => trim($name),
                        'qty' => max(1, (int) ($qtys[$idx] ?? 1)),
                        'unit_price' => max(0, (float) ($prices[$idx] ?? 0)),
                    ];
                }
            }
        } elseif (is_string($names) && trim($names) !== '') {
            $items[] = [
                'name' => trim($names),
                'qty' => 1,
                'unit_price' => max(0, (float) $request->input('item_price', 0)),
            ];
        }

        if (empty($items)) {
            $items[] = ['name' => 'Software Development Services', 'qty' => 1, 'unit_price' => 0];
        }

        return [
            'client_id' => $request->input('client_id'),
            'project_id' => $request->input('project_id'),
            'invoice_date' => $request->input('invoice_date'),
            'due_date' => $request->input('due_date'),
            'items' => $items,
            'discount' => (float) ($request->input('discount') ?? 0),
            'gst_enabled' => $request->boolean('gst_enabled'),
            'gst_percent' => (float) ($request->input('gst_percent') ?? 18),
            'payment_status' => $request->input('payment_status', 'Unpaid'),
        ];
    }
}
