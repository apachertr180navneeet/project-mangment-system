<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectModule;
use App\Models\ProjectTest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectTestController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = ProjectTest::with(['project', 'module']);
        if ($q = $request->get('q')) {
            $query->where(fn ($w) => $w->where('title', 'like', "%{$q}%")->orWhere('code', 'like', "%{$q}%"));
        }
        if ($pid = $request->get('project_id')) {
            $query->where('project_id', $pid);
        }
        if ($type = $request->get('test_type')) {
            $query->where('test_type', $type);
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $tests = $query->latest()->paginate(12)->withQueryString();
        $projects = Project::orderBy('name')->get();
        $modules = ProjectModule::orderBy('name')->get();
        $stats = [
            'total' => ProjectTest::count(),
            'passed' => ProjectTest::where('status', 'Passed')->count(),
            'failed' => ProjectTest::whereIn('status', ['Failed', 'Blocked'])->count(),
            'pending' => ProjectTest::whereIn('status', ['Pending', 'In Testing'])->count(),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'tableHtml' => view('testing.partials.table', compact('tests'))->render(),
                'stats' => $stats,
                'total' => $tests->total(),
            ]);
        }

        return view('testing.index', compact('tests', 'projects', 'modules', 'stats'));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);
        $data['code'] = 'TST-' . str_pad((string) ((ProjectTest::withTrashed()->max('id') ?? 0) + 1), 3, '0', STR_PAD_LEFT);
        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storeImage($request);
        }
        $test = ProjectTest::create($data);

        return response()->json([
            'success' => true,
            'message' => "Issue / test {$test->code} saved.",
            'test' => $test,
        ]);
    }

    public function update(Request $request, ProjectTest $testing): JsonResponse
    {
        $data = $this->validated($request);
        if ($request->boolean('remove_image')) {
            $data['image_path'] = null;
        }
        if ($request->hasFile('image')) {
            $data['image_path'] = $this->storeImage($request);
        }
        $testing->update($data);

        return response()->json([
            'success' => true,
            'message' => "Issue / test {$testing->code} updated.",
            'test' => $testing,
        ]);
    }

    public function updateStatus(Request $request, ProjectTest $testing): JsonResponse
    {
        $status = $request->validate([
            'status' => ['required', 'in:Pending,In Testing,Passed,Failed,Blocked'],
        ])['status'];

        $testing->update([
            'status' => $status,
            'tested_date' => in_array($status, ['Passed', 'Failed'], true) ? ($testing->tested_date ?: now()->toDateString()) : $testing->tested_date,
        ]);

        return response()->json([
            'success' => true,
            'message' => "{$testing->code} marked as {$status}.",
        ]);
    }

    public function destroy(ProjectTest $testing): JsonResponse
    {
        $testing->delete();

        return response()->json([
            'success' => true,
            'message' => 'Test case deleted.',
        ]);
    }

    private function storeImage(Request $request): string
    {
        $file = $request->file('image');
        $filename = 'qa-' . time() . '-' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/testing'), $filename);

        return 'uploads/testing/' . $filename;
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'project_module_id' => ['nullable', 'exists:project_modules,id'],
            'title' => ['required', 'string', 'max:255'],
            'test_type' => ['required', 'string', 'max:50'],
            'severity' => ['required', 'string', 'max:50'],
            'status' => ['required', 'in:Pending,In Testing,Passed,Failed,Blocked'],
            'tested_date' => ['nullable', 'date'],
            'steps' => ['nullable', 'string'],
            'expected_result' => ['nullable', 'string'],
            'actual_result' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);
        unset($validated['image']);

        return $validated;
    }
}
