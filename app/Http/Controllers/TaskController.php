<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectModule;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = Task::with(['project', 'module']);
        if ($q = $request->get('q')) {
            $query->where(fn ($w) => $w->where('title', 'like', "%{$q}%")->orWhere('code', 'like', "%{$q}%"));
        }
        if ($pid = $request->get('project_id')) {
            $query->where('project_id', $pid);
        }
        if ($pri = $request->get('priority')) {
            $query->where('priority', $pri);
        }
        $tasks = $query->latest()->get();
        $projects = Project::orderBy('name')->get();

        $stats = [
            'total' => Task::count(),
            'todo' => Task::where('status', 'To Do')->count(),
            'active' => Task::whereIn('status', ['In Progress', 'Review'])->count(),
            'done' => Task::where('status', 'Done')->count(),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'boardHtml' => view('tasks.partials.board', compact('tasks'))->render(),
                'listHtml' => view('tasks.partials.list', compact('tasks'))->render(),
                'stats' => $stats,
                'total' => $tasks->count(),
            ]);
        }

        return view('tasks.index', compact('tasks', 'projects', 'stats'));
    }

    public function create(Request $request): View
    {
        $projects = Project::orderBy('name')->get();
        $modules = ProjectModule::orderBy('name')->get();
        $nextCode = 'TSK-' . (100 + (Task::withTrashed()->max('id') ?? 0) + 1);

        return view('tasks.form', [
            'task' => null,
            'projects' => $projects,
            'modules' => $modules,
            'nextCode' => $nextCode,
            'prefillProjectId' => $request->get('project_id'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['code'] = $request->input('code') ?: ('TSK-' . (100 + (Task::withTrashed()->max('id') ?? 0) + 1));
        $data['subtasks'] = [];
        $data['comments'] = [];
        $task = Task::create($data);

        return redirect()->route('tasks.show', $task)->with('success', 'Task created.');
    }

    public function show(Task $task): View
    {
        $task->load('project', 'module');

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task): View
    {
        $projects = Project::orderBy('name')->get();
        $modules = ProjectModule::all();

        return view('tasks.form', ['task' => $task, 'projects' => $projects, 'modules' => $modules, 'nextCode' => $task->code]);
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $task->update($this->validated($request));

        return redirect()->route('tasks.show', $task)->with('success', 'Task updated.');
    }

    public function destroy(Request $request, Task $task): RedirectResponse|JsonResponse
    {
        $task->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Task deleted successfully.',
            ]);
        }

        return redirect()->route('tasks.index')->with('success', 'Task deleted.');
    }

    public function move(Request $request, Task $task): RedirectResponse|JsonResponse
    {
        $status = $request->validate(['status' => 'required|in:To Do,In Progress,Review,Done'])['status'];
        $task->update(['status' => $status]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "{$task->code} moved to {$status}.",
            ]);
        }

        return back()->with('success', 'Task status updated.');
    }

    public function addSubtask(Request $request, Task $task): RedirectResponse
    {
        $title = trim((string) $request->validate(['title' => 'required|string|max:255'])['title']);
        $subs = $task->subtasks ?? [];
        $subs[] = ['title' => $title, 'done' => false];
        $task->update(['subtasks' => $subs]);

        return back()->with('success', 'Subtask added.');
    }

    public function toggleSubtask(Task $task, int $index): RedirectResponse
    {
        $subs = $task->subtasks ?? [];
        if (isset($subs[$index])) {
            $subs[$index]['done'] = ! ($subs[$index]['done'] ?? false);
            $task->update(['subtasks' => $subs]);
        }

        return back();
    }

    public function addComment(Request $request, Task $task): RedirectResponse
    {
        $comment = trim((string) $request->validate(['comment' => 'required|string|max:500'])['comment']);
        $comments = $task->comments ?? [];
        $comments[] = (auth()->user()->name ?? 'Navneet') . ': ' . $comment;
        $task->update(['comments' => $comments]);

        return back()->with('success', 'Comment added.');
    }

    public function logTime(Request $request, Task $task): RedirectResponse
    {
        $hours = (float) $request->validate(['hours' => 'required|numeric|min:0.01'])['hours'];
        $task->update(['actual_hours' => round((float) $task->actual_hours + $hours, 2)]);

        return back()->with('success', 'Logged ' . $hours . ' hrs to task.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'project_module_id' => ['nullable', 'exists:project_modules,id'],
            'title' => ['required', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'deadline' => ['nullable', 'date'],
            'est_hours' => ['required', 'numeric', 'min:0'],
            'actual_hours' => ['required', 'numeric', 'min:0'],
            'priority' => ['required', 'string'],
            'status' => ['required', 'string'],
            'description' => ['nullable', 'string'],
        ]);
    }
}
