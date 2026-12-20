<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use App\Models\WhatsappLog;
use App\Models\WhatsappTemplate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WhatsAppController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $clients = Client::orderBy('company')->get();
        $projects = Project::with('payments', 'tasks')->orderBy('name')->get();
        $templates = WhatsappTemplate::orderBy('name')->get();

        $search = trim((string) $request->get('q', ''));
        $clientFilter = $request->get('client_id');

        $logsQuery = WhatsappLog::with('client')->latest();
        if ($search !== '') {
            $logsQuery->where(function ($q) use ($search) {
                $q->where('template_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%")
                    ->orWhereHas('client', fn ($cq) => $cq->where('company', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%"));
            });
        }
        if ($clientFilter) {
            $logsQuery->where('client_id', $clientFilter);
        }

        $logs = $logsQuery->take(25)->get();

        $stats = [
            'total_logs' => WhatsappLog::count(),
            'templates' => $templates->count(),
            'clients_reached' => WhatsappLog::distinct('client_id')->count('client_id'),
            'today_logs' => WhatsappLog::whereDate('created_at', now()->toDateString())->count(),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'logsHtml' => view('whatsapp.partials.logs', compact('logs'))->render(),
                'stats' => $stats,
            ]);
        }

        return view('whatsapp.index', compact('clients', 'projects', 'templates', 'logs', 'stats', 'search', 'clientFilter'));
    }

    public function log(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'template_name' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);
        $client = Client::findOrFail($data['client_id']);
        $log = WhatsappLog::create([
            'client_id' => $client->id,
            'template_name' => $data['template_name'],
            'phone' => $client->whatsapp ?: $client->mobile,
            'message' => $data['message'],
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message' => 'WhatsApp message logged to history.',
                'log' => $log,
            ]);
        }

        return back()->with('success', 'WhatsApp message logged to history.');
    }

    public function destroyLog(Request $request, WhatsappLog $log): RedirectResponse|JsonResponse
    {
        $log->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['message' => 'Communication log removed.']);
        }

        return back()->with('success', 'Communication log removed.');
    }

    public function templates(Request $request): View|JsonResponse
    {
        $search = trim((string) $request->get('q', ''));
        $query = WhatsappTemplate::orderBy('name');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");
            });
        }

        $templates = $query->get();
        $stats = [
            'total' => WhatsappTemplate::count(),
            'used_count' => WhatsappLog::count(),
            'clients_reached' => WhatsappLog::distinct('client_id')->count('client_id'),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'tableHtml' => view('whatsapp.partials.templates-table', compact('templates'))->render(),
                'stats' => $stats,
            ]);
        }

        return view('whatsapp.templates', compact('templates', 'stats', 'search'));
    }

    public function storeTemplate(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50'],
            'body' => ['required', 'string'],
        ]);

        if (empty($data['code'])) {
            $nextId = (WhatsappTemplate::withTrashed()->max('id') ?? 0) + 1;
            $data['code'] = 'WA-' . str_pad((string) $nextId, 3, '0', STR_PAD_LEFT);
        }

        $template = WhatsappTemplate::create($data);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message' => 'WhatsApp template created.',
                'template' => $template,
            ]);
        }

        return redirect()->route('whatsapp.templates')->with('success', 'WhatsApp template created.');
    }

    public function updateTemplate(Request $request, WhatsappTemplate $template): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50'],
            'body' => ['required', 'string'],
        ]);

        if (empty($data['code'])) {
            unset($data['code']);
        }

        $template->update($data);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message' => 'WhatsApp template updated.',
                'template' => $template,
            ]);
        }

        return redirect()->route('whatsapp.templates')->with('success', 'WhatsApp template updated.');
    }

    public function destroyTemplate(Request $request, WhatsappTemplate $template): RedirectResponse|JsonResponse
    {
        $template->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['message' => 'WhatsApp template deleted.']);
        }

        return redirect()->route('whatsapp.templates')->with('success', 'WhatsApp template deleted.');
    }
}
