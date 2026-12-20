<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReminderController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $today = now()->toDateString();
        $all = Reminder::orderBy('due_date')->orderBy('due_time')->get();

        $counts = [
            'all' => $all->count(),
            'today' => $all->where('status', '!=', 'Completed')->where('due_date', $today)->count(),
            'upcoming' => $all->where('status', '!=', 'Completed')->where('due_date', '>', $today)->count(),
            'overdue' => $all->where('status', '!=', 'Completed')->where('due_date', '<', $today)->count(),
            'completed' => $all->where('status', 'Completed')->count(),
        ];

        $filter = $request->get('filter', 'all');
        $search = trim((string) $request->get('q', ''));

        $reminders = $all->filter(function ($r) use ($filter, $today, $search) {
            $matchesFilter = match ($filter) {
                'today' => $r->status !== 'Completed' && $r->due_date === $today,
                'upcoming' => $r->status !== 'Completed' && $r->due_date > $today,
                'overdue' => $r->status !== 'Completed' && $r->due_date < $today,
                'completed' => $r->status === 'Completed',
                default => true,
            };

            if (!$matchesFilter) {
                return false;
            }

            if ($search === '') {
                return true;
            }

            $needle = mb_strtolower($search);
            return str_contains(mb_strtolower((string) $r->title), $needle)
                || str_contains(mb_strtolower((string) $r->code), $needle)
                || str_contains(mb_strtolower((string) $r->category), $needle)
                || str_contains(mb_strtolower((string) $r->related), $needle);
        });

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'tableHtml' => view('reminders.partials.table', compact('reminders', 'today'))->render(),
                'counts' => $counts,
            ]);
        }

        return view('reminders.index', compact('reminders', 'counts', 'filter', 'today', 'search'));
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'due_date' => ['required', 'date'],
            'due_time' => ['nullable', 'string', 'max:50'],
            'related' => ['nullable', 'string', 'max:255'],
        ]);
        $nextId = (Reminder::withTrashed()->max('id') ?? 0) + 1;
        $data['code'] = 'REM-' . str_pad((string) $nextId, 3, '0', STR_PAD_LEFT);
        $data['status'] = 'Pending';
        $reminder = Reminder::create($data);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message' => 'Reminder scheduled.',
                'reminder' => $reminder,
            ]);
        }

        return redirect()->route('reminders.index')->with('success', 'Reminder scheduled.');
    }

    public function update(Request $request, Reminder $reminder): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'due_date' => ['required', 'date'],
            'due_time' => ['nullable', 'string', 'max:50'],
            'related' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:Pending,Completed'],
        ]);

        $reminder->update($data);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message' => 'Reminder updated.',
                'reminder' => $reminder,
            ]);
        }

        return redirect()->route('reminders.index')->with('success', 'Reminder updated.');
    }

    public function complete(Request $request, Reminder $reminder): RedirectResponse|JsonResponse
    {
        $reminder->update(['status' => 'Completed']);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message' => 'Reminder marked as completed.',
                'reminder' => $reminder,
            ]);
        }

        return back()->with('success', 'Reminder completed.');
    }

    public function destroy(Request $request, Reminder $reminder): RedirectResponse|JsonResponse
    {
        $reminder->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['message' => 'Reminder deleted.']);
        }

        return redirect()->route('reminders.index')->with('success', 'Reminder deleted.');
    }
}
