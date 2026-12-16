<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(): View
    {
        $expenses = Expense::with('project')->latest()->paginate(15);

        return view('expenses.index', compact('expenses'));
    }

    public function create(): View
    {
        $projects = Project::orderBy('name')->get();

        return view('expenses.form', compact('projects'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'project_id' => ['nullable', 'exists:projects,id'],
            'category' => ['required', 'string'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'expense_date' => ['required', 'date'],
            'mode' => ['required', 'string'],
            'status' => ['required', 'string'],
        ]);
        $data['code'] = 'EXP-' . str_pad((string) (Expense::count() + 1), 3, '0', STR_PAD_LEFT);
        Expense::create($data);

        return redirect()->route('expenses.index')->with('success', 'Expense recorded.');
    }
}
