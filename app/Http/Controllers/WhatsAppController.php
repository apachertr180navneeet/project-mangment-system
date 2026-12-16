<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Project;
use App\Models\WhatsappLog;
use App\Models\WhatsappTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WhatsAppController extends Controller
{
    public function index(): View
    {
        $clients = Client::orderBy('company')->get();
        $projects = Project::with('payments', 'tasks')->orderBy('name')->get();
        $templates = WhatsappTemplate::all();
        $logs = WhatsappLog::with('client')->latest()->take(15)->get();

        return view('whatsapp.index', compact('clients', 'projects', 'templates', 'logs'));
    }

    public function log(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'client_id' => ['required', 'exists:clients,id'],
            'template_name' => ['required', 'string'],
            'message' => ['required', 'string'],
        ]);
        $client = Client::findOrFail($data['client_id']);
        WhatsappLog::create([
            'client_id' => $client->id,
            'template_name' => $data['template_name'],
            'phone' => $client->whatsapp ?: $client->mobile,
            'message' => $data['message'],
        ]);

        return back()->with('success', 'WhatsApp message logged to history.');
    }

    public function templates(): View
    {
        $templates = WhatsappTemplate::all();

        return view('whatsapp.templates', compact('templates'));
    }
}
