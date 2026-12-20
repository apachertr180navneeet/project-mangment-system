<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = Expense::with('project');
        if ($q = $request->get('q')) {
            $query->where(fn ($w) => $w->where('code', 'like', "%{$q}%")
                ->orWhere('description', 'like', "%{$q}%")
                ->orWhereHas('project', fn ($p) => $p->where('name', 'like', "%{$q}%")));
        }
        if ($category = $request->get('category')) {
            $query->where('category', $category);
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $expenses = $query->latest('expense_date')->latest('id')->paginate(15)->withQueryString();
        $stats = [
            'total_amount' => (float) Expense::sum('amount'),
            'approved_amount' => (float) Expense::where('status', 'Approved')->sum('amount'),
            'pending_amount' => (float) Expense::where('status', 'Pending')->sum('amount'),
            'count' => Expense::count(),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'tableHtml' => view('expenses.partials.table', compact('expenses'))->render(),
                'stats' => $stats,
                'total' => $expenses->total(),
            ]);
        }

        return view('expenses.index', compact('expenses', 'stats'));
    }

    public function create(): View
    {
        $projects = Project::orderBy('name')->get();
        $nextCode = 'EXP-' . str_pad((string) ((Expense::withTrashed()->max('id') ?? 0) + 1), 3, '0', STR_PAD_LEFT);

        return view('expenses.form', ['expense' => null, 'projects' => $projects, 'nextCode' => $nextCode]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['code'] = 'EXP-' . str_pad((string) ((Expense::withTrashed()->max('id') ?? 0) + 1), 3, '0', STR_PAD_LEFT);
        Expense::create($data);

        return redirect()->route('expenses.index')->with('success', 'Expense recorded.');
    }

    public function edit(Expense $expense): View
    {
        $projects = Project::orderBy('name')->get();

        return view('expenses.form', ['expense' => $expense, 'projects' => $projects, 'nextCode' => $expense->code]);
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        $expense->update($this->validated($request));

        return redirect()->route('expenses.index')->with('success', 'Expense updated.');
    }

    public function updateStatus(Request $request, Expense $expense): JsonResponse
    {
        $status = $request->validate([
            'status' => ['required', 'in:Approved,Pending'],
        ])['status'];

        $expense->update(['status' => $status]);

        return response()->json([
            'success' => true,
            'message' => "{$expense->code} marked as {$status}.",
        ]);
    }

    public function destroy(Request $request, Expense $expense): RedirectResponse|JsonResponse
    {
        $expense->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Expense deleted successfully.',
            ]);
        }

        return redirect()->route('expenses.index')->with('success', 'Expense deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'project_id' => ['nullable', 'exists:projects,id'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'expense_date' => ['required', 'date'],
            'mode' => ['required', 'string', 'max:50'],
            'status' => ['required', 'in:Approved,Pending'],
        ]);
    }
}
