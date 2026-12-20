<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = Client::withCount('projects');
        if ($q = $request->get('q')) {
            $query->where(fn ($w) => $w->where('code', 'like', "%{$q}%")
                ->orWhere('company', 'like', "%{$q}%")
                ->orWhere('name', 'like', "%{$q}%")
                ->orWhere('mobile', 'like', "%{$q}%")
                ->orWhere('gstin', 'like', "%{$q}%"));
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        $clients = $query->latest()->paginate(10)->withQueryString();
        $stats = [
            'total' => Client::count(),
            'active' => Client::where('status', 'Active')->count(),
            'inactive' => Client::where('status', 'Inactive')->count(),
            'gst' => Client::whereNotNull('gstin')->where('gstin', '!=', '')->count(),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'tableHtml' => view('clients.partials.table', compact('clients'))->render(),
                'stats' => $stats,
                'total' => $clients->total(),
            ]);
        }

        return view('clients.index', compact('clients', 'stats'));
    }

    public function create(): View
    {
        $nextCode = 'GSG-C' . str_pad((string) ((Client::withTrashed()->max('id') ?? 0) + 1), 2, '0', STR_PAD_LEFT);
        $clientTypes = $this->clientTypes();

        return view('clients.form', ['client' => null, 'nextCode' => $nextCode, 'clientTypes' => $clientTypes]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $data = $this->validated($request);
        $data['code'] = $request->input('code') ?: ('GSG-C' . str_pad((string) ((Client::withTrashed()->max('id') ?? 0) + 1), 2, '0', STR_PAD_LEFT));
        $data['contact_person'] = ! empty($data['contact_person']) ? $data['contact_person'] : $data['name'];
        $data['type'] = ! empty($data['type']) ? $data['type'] : 'Enterprise';
        $data['status'] = ! empty($data['status']) ? $data['status'] : 'Active';
        $data['whatsapp'] = ! empty($data['whatsapp']) ? $data['whatsapp'] : ('91' . preg_replace('/\D+/', '', $data['mobile']));

        $client = Client::create($data);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Client added successfully.',
                'client' => $client,
                'redirect' => route('clients.show', $client),
            ]);
        }

        return redirect()->route('clients.show', $client)->with('success', 'Client saved successfully.');
    }

    public function show(Client $client): View
    {
        $client->load(['projects', 'quotations', 'invoices', 'payments', 'whatsappLogs']);

        return view('clients.show', compact('client'));
    }

    public function edit(Client $client): View
    {
        $clientTypes = $this->clientTypes();

        return view('clients.form', ['client' => $client, 'nextCode' => $client->code, 'clientTypes' => $clientTypes]);
    }

    public function update(Request $request, Client $client): RedirectResponse|JsonResponse
    {
        $data = $this->validated($request);
        $data['contact_person'] = ! empty($data['contact_person']) ? $data['contact_person'] : $data['name'];
        $data['type'] = ! empty($data['type']) ? $data['type'] : ($client->type ?: 'Enterprise');
        $data['status'] = ! empty($data['status']) ? $data['status'] : ($client->status ?: 'Active');
        $data['whatsapp'] = ! empty($data['whatsapp']) ? $data['whatsapp'] : ('91' . preg_replace('/\D+/', '', $data['mobile']));

        $client->update($data);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Client updated successfully.',
                'client' => $client,
                'redirect' => route('clients.show', $client),
            ]);
        }

        return redirect()->route('clients.show', $client)->with('success', 'Client updated successfully.');
    }

    private function clientTypes(): array
    {
        $defaults = ['Enterprise', 'Manufacturing', 'Education', 'Retail & E-Commerce', 'Healthcare', 'Logistics', 'Real Estate', 'IT & SaaS', 'NGO / Enterprise'];
        if (class_exists(\App\Models\Master::class)) {
            $masterTypes = \App\Models\Master::where('type', 'industry')->orderBy('name')->pluck('name')->all();
            if (! empty($masterTypes)) {
                return array_values(array_unique(array_merge($masterTypes, $defaults)));
            }
        }

        return $defaults;
    }

    public function updateStatus(Request $request, Client $client): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:Active,Inactive'],
        ]);
        $client->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => "{$client->company} marked as {$client->status}.",
        ]);
    }

    public function destroy(Request $request, Client $client): RedirectResponse|JsonResponse
    {
        $client->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Client deleted successfully.',
            ]);
        }

        return redirect()->route('clients.index')->with('success', 'Client deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'mobile' => ['required', 'string', 'max:20'],
            'whatsapp' => ['nullable', 'string', 'max:25'],
            'email' => ['nullable', 'email', 'max:255'],
            'gstin' => ['nullable', 'string', 'max:30'],
            'type' => ['nullable', 'string'],
            'status' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
        ]);
    }
}
