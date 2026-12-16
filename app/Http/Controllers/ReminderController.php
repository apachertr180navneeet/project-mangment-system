<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReminderController extends Controller
{
    public function index(Request $request): View
    {
        $today = now()->toDateString();
        $all = Reminder::orderBy('due_date')->get();

        $counts = [
            'today' => $all->where('status', '!=', 'Completed')->where('due_date', $today)->count(),
            'upcoming' => $all->where('status', '!=', 'Completed')->where('due_date', '>', $today)->count(),
            'overdue' => $all->where('status', '!=', 'Completed')->where('due_date', '<', $today)->count(),
            'completed' => $all->where('status', 'Completed')->count(),
        ];

        $filter = $request->get('filter', 'all');
        $reminders = $all->filter(function ($r) use ($filter, $today) {
            return match ($filter) {
                'today' => $r->status !== 'Completed' && $r->due_date === $today,
                'upcoming' => $r->status !== 'Completed' && $r->due_date > $today,
                'overdue' => $r->status !== 'Completed' && $r->due_date < $today,
                'completed' => $r->status === 'Completed',
                default => true,
            };
        });

        return view('reminders.index', compact('reminders', 'counts', 'filter', 'today'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string'],
            'due_date' => ['required', 'date'],
            'due_time' => ['nullable', 'string'],
            'related' => ['nullable', 'string'],
        ]);
        $data['code'] = 'REM-' . str_pad((string) (Reminder::count() + 1), 3, '0', STR_PAD_LEFT);
        $data['status'] = 'Pending';
        Reminder::create($data);

        return redirect()->route('reminders.index')->with('success', 'Reminder scheduled.');
    }

    public function complete(Reminder $reminder): RedirectResponse
    {
        $reminder->update(['status' => 'Completed']);

        return back()->with('success', 'Reminder completed.');
    }
}
