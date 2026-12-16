<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Lead;
use App\Models\LeadFollowup;
use App\Models\Master;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = Lead::query();
        if ($q = $request->get('q')) {
            $query->where(fn ($w) => $w->where('lead_code', 'like', "%{$q}%")
                ->orWhere('client_name', 'like', "%{$q}%")
                ->orWhere('company', 'like', "%{$q}%")
                ->orWhere('mobile', 'like', "%{$q}%"));
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        if ($source = $request->get('source')) {
            $query->where('source', $source);
        }

        $leads = $query->latest()->paginate(10)->withQueryString();
        $stats = [
            'total' => Lead::count(),
            'new' => Lead::where('status', 'New')->count(),
            'followup' => Lead::whereIn('status', ['Contacted', 'Follow-up', 'Quotation Sent'])->count(),
            'converted' => Lead::where('status', 'Converted')->count(),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'tableHtml' => view('leads.partials.table', compact('leads'))->render(),
                'stats' => $stats,
                'total' => $leads->total(),
            ]);
        }

        $categories = Master::where('type', 'category')->where('is_active', true)->orderBy('name')->pluck('name');
        $sources = Master::where('type', 'source')->where('is_active', true)->orderBy('name')->pluck('name');

        return view('leads.index', compact('leads', 'stats', 'categories', 'sources'));
    }

    public function create(): View
    {
        $nextCode = 'LD-' . (1000 + Lead::count() + 1);
        $categories = Master::where('type', 'category')->where('is_active', true)->orderBy('name')->pluck('name');
        $sources = Master::where('type', 'source')->where('is_active', true)->orderBy('name')->pluck('name');
        $industries = Master::where('type', 'industry')->where('is_active', true)->orderBy('name')->pluck('name');
        $clients = Client::orderBy('name')->get();

        return view('leads.create', ['nextCode' => $nextCode, 'categories' => $categories, 'sources' => $sources, 'industries' => $industries, 'clients' => $clients]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $data = $this->validated($request);
        $data['source'] = $data['source'] ?? '';
        $data['category'] = $data['category'] ?? '';
        $data['budget'] = $data['budget'] ?? 0;
        $data['lead_code'] = $request->input('lead_code') ?: ('LD-' . (1000 + (Lead::max('id') ?? 0) + 1));
        $data['whatsapp'] = ! empty($data['whatsapp']) ? $data['whatsapp'] : ('91' . preg_replace('/\D+/', '', $data['mobile']));

        $lead = Lead::create($data);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Lead created successfully.',
                'lead' => $lead,
            ]);
        }

        return redirect()->route('leads.show', $lead)->with('success', 'Lead created successfully.');
    }

    public function show(Lead $lead): View
    {
        $lead->load('followups');
        $client = Client::where('company', $lead->company)->first();
        $quotations = $client ? $client->quotations : collect();

        return view('leads.show', compact('lead', 'quotations'));
    }

    public function edit(Lead $lead): View
    {
        $categories = Master::where('type', 'category')->where('is_active', true)->orderBy('name')->pluck('name');
        $sources = Master::where('type', 'source')->where('is_active', true)->orderBy('name')->pluck('name');
        $industries = Master::where('type', 'industry')->where('is_active', true)->orderBy('name')->pluck('name');
        $clients = Client::orderBy('name')->get();

        return view('leads.edit', ['lead' => $lead, 'nextCode' => $lead->lead_code, 'categories' => $categories, 'sources' => $sources, 'industries' => $industries, 'clients' => $clients]);
    }

    public function update(Request $request, Lead $lead): RedirectResponse|JsonResponse
    {
        $data = $this->validated($request);
        $data['source'] = $data['source'] ?? '';
        $data['category'] = $data['category'] ?? '';
        $data['budget'] = $data['budget'] ?? $lead->budget ?? 0;
        $data['whatsapp'] = ! empty($data['whatsapp']) ? $data['whatsapp'] : ('91' . preg_replace('/\D+/', '', $data['mobile']));
        $lead->update($data);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Lead updated successfully.',
                'lead' => $lead,
            ]);
        }

        return redirect()->route('leads.show', $lead)->with('success', 'Lead updated successfully.');
    }

    public function updateStatus(Request $request, Lead $lead): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:New,Contacted,Follow-up,Quotation Sent,Converted,Lost'],
        ]);
        $lead->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => "Lead {$lead->lead_code} marked as {$lead->status}.",
        ]);
    }

    public function destroy(Request $request, Lead $lead): RedirectResponse|JsonResponse
    {
        $lead->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Lead deleted successfully.',
            ]);
        }

        return redirect()->route('leads.index')->with('success', 'Lead deleted.');
    }

    public function followups(Request $request): View|JsonResponse
    {
        $filter = $request->get('filter', 'all');
        $today = now()->toDateString();

        $baseQuery = Lead::whereNotIn('status', ['Converted', 'Lost']);
        $counts = [
            'all' => (clone $baseQuery)->count(),
            'due' => (clone $baseQuery)->whereNotNull('follow_up_date')->where('follow_up_date', '<=', $today)->count(),
            'upcoming' => (clone $baseQuery)->whereNotNull('follow_up_date')->where('follow_up_date', '>', $today)->count(),
            'unscheduled' => (clone $baseQuery)->whereNull('follow_up_date')->count(),
        ];

        $query = clone $baseQuery;
        if ($filter === 'due') {
            $query->whereNotNull('follow_up_date')->where('follow_up_date', '<=', $today);
        } elseif ($filter === 'upcoming') {
            $query->whereNotNull('follow_up_date')->where('follow_up_date', '>', $today);
        } elseif ($filter === 'unscheduled') {
            $query->whereNull('follow_up_date');
        }

        if ($q = $request->get('q')) {
            $query->where(fn ($w) => $w->where('lead_code', 'like', "%{$q}%")
                ->orWhere('client_name', 'like', "%{$q}%")
                ->orWhere('company', 'like', "%{$q}%"));
        }

        $leads = $query->with('followups')->orderByRaw('follow_up_date IS NULL, follow_up_date ASC')->get();
        $allOpenLeads = Lead::whereNotIn('status', ['Converted', 'Lost'])->orderBy('company')->get();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'tableHtml' => view('leads.partials.followups-table', compact('leads'))->render(),
                'counts' => $counts,
            ]);
        }

        return view('leads.followups', compact('leads', 'counts', 'filter', 'allOpenLeads'));
    }

    public function updateFollowup(Request $request, Lead $lead): JsonResponse
    {
        $data = $request->validate([
            'interaction_type' => ['nullable', 'string', 'max:100'],
            'conversation_date' => ['nullable', 'date'],
            'outcome' => ['nullable', 'string', 'max:100'],
            'follow_up_date' => ['required', 'date'],
            'status' => ['required', 'in:New,Contacted,Follow-up,Quotation Sent,Converted,Lost'],
            'notes' => ['nullable', 'string'],
        ]);

        LeadFollowup::create([
            'lead_id' => $lead->id,
            'interaction_type' => $data['interaction_type'] ?: 'Follow-up Call',
            'conversation_date' => $data['conversation_date'] ?: now()->toDateString(),
            'outcome' => $data['outcome'] ?: null,
            'summary' => $data['notes'] ?: null,
            'next_follow_up_date' => $data['follow_up_date'],
        ]);

        $lead->update([
            'follow_up_date' => $data['follow_up_date'],
            'status' => $data['status'],
            'notes' => $data['notes'] ?? $lead->notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => "Conversation logged & next follow-up set for {$lead->company} ({$lead->follow_up_date}).",
            'lead' => $lead,
        ]);
    }

    public function followupHistory(Lead $lead): JsonResponse
    {
        return response()->json([
            'lead' => $lead,
            'history' => $lead->followups()->get(),
        ]);
    }

    public function updateFollowupLog(Request $request, LeadFollowup $followup): JsonResponse
    {
        $data = $request->validate([
            'interaction_type' => ['required', 'string', 'max:100'],
            'conversation_date' => ['required', 'date'],
            'outcome' => ['nullable', 'string', 'max:100'],
            'follow_up_date' => ['required', 'date'],
            'status' => ['required', 'in:New,Contacted,Follow-up,Quotation Sent,Converted,Lost'],
            'notes' => ['required', 'string'],
        ]);

        $followup->update([
            'interaction_type' => $data['interaction_type'],
            'conversation_date' => $data['conversation_date'],
            'outcome' => $data['outcome'] ?: null,
            'summary' => $data['notes'],
            'next_follow_up_date' => $data['follow_up_date'],
        ]);

        $lead = $followup->lead;
        if ($lead) {
            $lead->update([
                'follow_up_date' => $data['follow_up_date'],
                'status' => $data['status'],
                'notes' => $data['notes'],
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Conversation log updated.',
            'followup' => $followup,
        ]);
    }

    public function destroyFollowupLog(LeadFollowup $followup): JsonResponse
    {
        $lead = $followup->lead;
        $followup->delete();

        if ($lead) {
            $latest = $lead->followups()->first();
            $lead->update([
                'follow_up_date' => $latest?->next_follow_up_date,
                'notes' => $latest?->summary,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Conversation log deleted.',
        ]);
    }

    public function convert(Lead $lead): RedirectResponse
    {
        $lead->update(['status' => 'Converted']);

        $client = Client::firstOrCreate(
            ['company' => $lead->company],
            [
                'code' => 'GSG-C' . str_pad((string) (Client::count() + 1), 2, '0', STR_PAD_LEFT),
                'name' => $lead->client_name,
                'contact_person' => $lead->client_name,
                'mobile' => $lead->mobile,
                'whatsapp' => $lead->whatsapp ?: ('91' . $lead->mobile),
                'email' => $lead->email,
                'address' => 'India',
                'type' => 'Enterprise',
                'status' => 'Active',
            ]
        );

        $project = Project::create([
            'code' => 'GSG-P' . str_pad((string) (Project::count() + 1), 2, '0', STR_PAD_LEFT),
            'name' => $lead->category . ' - ' . $lead->company,
            'client_id' => $client->id,
            'lead_id' => $lead->id,
            'received_date' => now()->toDateString(),
            'approval_date' => now()->toDateString(),
            'start_date' => now()->toDateString(),
            'expected_delivery' => now()->addDays(45)->toDateString(),
            'amount' => $lead->budget,
            'priority' => 'High',
            'status' => 'New',
            'progress' => 0,
            'description' => $lead->description,
        ]);

        return redirect()->route('projects.show', $project)->with('success', 'Lead converted to Client & Project!');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'lead_date' => ['required', 'date'],
            'client_name' => ['required', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
            'mobile' => ['required', 'string', 'max:20'],
            'whatsapp' => ['nullable', 'string', 'max:25'],
            'email' => ['nullable', 'email', 'max:255'],
            'source' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'industry_type' => ['nullable', 'string', 'max:255'],
            'budget' => ['nullable', 'numeric', 'min:0'],
            'follow_up_date' => ['nullable', 'date'],
            'status' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);
    }
}
