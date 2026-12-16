<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $query = Invoice::with('client', 'project');
        if ($q = $request->get('q')) {
            $query->where('invoice_number', 'like', "%{$q}%");
        }
        $invoices = $query->latest()->paginate(15)->withQueryString();

        return view('invoices.index', compact('invoices'));
    }

    public function create(): View
    {
        $clients = Client::orderBy('company')->get();
        $projects = Project::orderBy('name')->get();
        $nextNumber = 'INV-2026-' . str_pad((string) (Invoice::count() + 1), 3, '0', STR_PAD_LEFT);

        return view('invoices.form', compact('clients', 'projects', 'nextNumber'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'project_id' => ['required', 'exists:projects,id'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['required', 'date'],
            'item_name' => ['required', 'string'],
            'item_price' => ['required', 'numeric', 'min:0'],
            'payment_status' => ['required', 'string'],
        ]);

        $invoice = Invoice::create([
            'invoice_number' => 'INV-2026-' . str_pad((string) (Invoice::count() + 1), 3, '0', STR_PAD_LEFT),
            'client_id' => $data['client_id'],
            'project_id' => $data['project_id'],
            'invoice_date' => $data['invoice_date'],
            'due_date' => $data['due_date'],
            'items' => [['name' => $data['item_name'], 'qty' => 1, 'unit_price' => (float) $data['item_price']]],
            'discount' => 0,
            'gst_enabled' => $request->boolean('gst_enabled'),
            'gst_percent' => 18,
            'payment_status' => $data['payment_status'],
        ]);

        return redirect()->route('invoices.preview', $invoice)->with('success', 'Invoice generated.');
    }

    public function preview(Invoice $invoice): View
    {
        $invoice->load('client', 'project');

        return view('invoices.preview', compact('invoice'));
    }
}
