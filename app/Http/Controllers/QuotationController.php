<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Master;
use App\Models\Package;
use App\Models\Project;
use App\Models\Quotation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuotationController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = Quotation::with('client');
        if ($q = $request->get('q')) {
            $query->where(fn ($w) => $w->where('quotation_number', 'like', "%{$q}%")
                ->orWhere('project_name', 'like', "%{$q}%")
                ->orWhereHas('client', fn ($c) => $c->where('company', 'like', "%{$q}%")));
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        $quotations = $query->latest()->paginate(10)->withQueryString();

        $allQtns = Quotation::all();
        $stats = [
            'total' => $allQtns->count(),
            'sent' => $allQtns->where('status', 'Sent')->count(),
            'approved' => $allQtns->where('status', 'Approved')->count(),
            'value' => $allQtns->sum(fn ($qtn) => $qtn->calculateTotals()['grand_total']),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'tableHtml' => view('quotations.partials.table', compact('quotations'))->render(),
                'stats' => $stats,
                'total' => $quotations->total(),
            ]);
        }

        return view('quotations.index', compact('quotations', 'stats'));
    }

    public function create(Request $request): View
    {
        $clients = Client::orderBy('company')->get();
        $packages = Package::all();
        $industries = Master::where('type', 'industry')->where('is_active', true)->orderBy('name')->pluck('name');
        $selectedPackage = $request->get('pkg') ? Package::find($request->get('pkg')) : null;
        $nextNumber = 'QTN-2026-' . str_pad((string) ((Quotation::withTrashed()->max('id') ?? 0) + 1), 3, '0', STR_PAD_LEFT);

        return view('quotations.create', ['clients' => $clients, 'packages' => $packages, 'industries' => $industries, 'selectedPackage' => $selectedPackage, 'nextNumber' => $nextNumber]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->parseQuotationRequest($request);
        $data['quotation_number'] = $request->input('quotation_number') ?: ('QTN-2026-' . str_pad((string) ((Quotation::withTrashed()->max('id') ?? 0) + 1), 3, '0', STR_PAD_LEFT));
        $data['revisions'] = [['version' => 'v1.0', 'date' => $data['quotation_date'], 'note' => 'Initial proposal']];

        $quotation = Quotation::create($data);

        return redirect()->route('quotations.preview', $quotation)->with('success', 'Quotation saved.');
    }

    public function show(Quotation $quotation): View
    {
        $quotation->load('client');

        return view('quotations.show', compact('quotation'));
    }

    public function preview(Quotation $quotation): View
    {
        $quotation->load('client');

        return view('quotations.preview', compact('quotation'));
    }

    public function edit(Quotation $quotation): View
    {
        $clients = Client::orderBy('company')->get();
        $packages = Package::all();
        $industries = Master::where('type', 'industry')->where('is_active', true)->orderBy('name')->pluck('name');

        return view('quotations.edit', ['quotation' => $quotation, 'clients' => $clients, 'packages' => $packages, 'industries' => $industries]);
    }

    public function update(Request $request, Quotation $quotation): RedirectResponse
    {
        $quotation->update($this->parseQuotationRequest($request));

        return redirect()->route('quotations.preview', $quotation)->with('success', 'Quotation updated.');
    }

    public function destroy(Request $request, Quotation $quotation): RedirectResponse|JsonResponse
    {
        $quotation->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Quotation deleted successfully.',
            ]);
        }

        return redirect()->route('quotations.index')->with('success', 'Quotation deleted.');
    }

    public function updateStatus(Request $request, Quotation $quotation): RedirectResponse|JsonResponse
    {
        $status = $request->validate(['status' => 'required|in:Draft,Sent,Approved,Rejected'])['status'];
        $quotation->update(['status' => $status]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "{$quotation->quotation_number} marked as {$status}.",
            ]);
        }

        return back()->with('success', 'Quotation status updated.');
    }

    public function revise(Quotation $quotation): RedirectResponse
    {
        $revs = $quotation->revisions ?? [];
        $ver = 'v1.' . count($revs);
        $revs[] = ['version' => $ver, 'date' => now()->toDateString(), 'note' => 'Revised scope/pricing'];
        $quotation->update(['revisions' => $revs]);

        return back()->with('success', "Revision {$ver} recorded.");
    }

    public function convert(Quotation $quotation): RedirectResponse
    {
        $quotation->update(['status' => 'Approved']);
        $totals = $quotation->calculateTotals();

        $project = Project::create([
            'code' => 'GSG-P' . str_pad((string) (Project::count() + 1), 2, '0', STR_PAD_LEFT),
            'name' => $quotation->project_name,
            'client_id' => $quotation->client_id,
            'quotation_id' => $quotation->id,
            'received_date' => now()->toDateString(),
            'approval_date' => now()->toDateString(),
            'start_date' => now()->toDateString(),
            'expected_delivery' => now()->addDays(45)->toDateString(),
            'amount' => $totals['grand_total'],
            'priority' => 'High',
            'status' => 'Planning',
            'progress' => 5,
            'description' => 'Converted from ' . $quotation->quotation_number,
        ]);

        return redirect()->route('projects.show', $project)->with('success', 'Quotation converted to Project!');
    }

    private function parseQuotationRequest(Request $request): array
    {
        $request->validate([
            'quotation_date' => ['required', 'date'],
            'expiry_date' => ['required', 'date'],
            'client_id' => ['required', 'exists:clients,id'],
            'project_name' => ['required', 'string', 'max:255'],
        ]);

        $names = $request->input('item_name', []);
        $qtys = $request->input('item_qty', []);
        $prices = $request->input('item_price', []);
        $items = [];
        foreach ($names as $idx => $name) {
            if (trim((string) $name) !== '') {
                $items[] = [
                    'name' => trim($name),
                    'qty' => max(1, (int) ($qtys[$idx] ?? 1)),
                    'unit_price' => max(0, (float) ($prices[$idx] ?? 0)),
                ];
            }
        }
        if (empty($items)) {
            $items[] = ['name' => $request->input('project_name'), 'qty' => 1, 'unit_price' => 0];
        }

        return [
            'quotation_date' => $request->input('quotation_date'),
            'expiry_date' => $request->input('expiry_date'),
            'client_id' => $request->input('client_id'),
            'project_name' => $request->input('project_name'),
            'industry_type' => $request->input('industry_type'),
            'pricing_type' => $request->input('pricing_type', 'Fixed Package Pricing'),
            'package_id' => $request->input('package_id') ?: null,
            'items' => $items,
            'discount' => (float) ($request->input('discount') ?? 0),
            'gst_enabled' => $request->boolean('gst_enabled'),
            'gst_percent' => (float) ($request->input('gst_percent') ?? 18),
            'payment_terms' => $request->input('payment_terms'),
            'terms' => $request->input('terms'),
            'status' => $request->input('status', 'Draft'),
        ];
    }
}
