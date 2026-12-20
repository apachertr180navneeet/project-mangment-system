<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectFeedback;
use App\Models\ProjectModule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectFeedbackController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $query = ProjectFeedback::with(['project', 'module', 'client']);
        if ($q = $request->get('q')) {
            $query->where(fn ($w) => $w->where('title', 'like', "%{$q}%")
                ->orWhere('code', 'like', "%{$q}%")
                ->orWhere('comments', 'like', "%{$q}%"));
        }
        if ($pid = $request->get('project_id')) {
            $query->where('project_id', $pid);
        }
        if ($cat = $request->get('category')) {
            $query->where('category', $cat);
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $feedbacks = $query->latest('feedback_date')->latest('id')->paginate(12)->withQueryString();
        $projects = Project::with('client')->orderBy('name')->get();
        $modules = ProjectModule::orderBy('name')->get();
        $avg = ProjectFeedback::avg('rating');
        $stats = [
            'total' => ProjectFeedback::count(),
            'open' => ProjectFeedback::whereIn('status', ['Open', 'In Review'])->count(),
            'resolved' => ProjectFeedback::whereIn('status', ['Resolved', 'Approved'])->count(),
            'avg_rating' => $avg ? number_format((float) $avg, 1) : '0.0',
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'tableHtml' => view('feedback.partials.table', compact('feedbacks'))->render(),
                'stats' => $stats,
                'total' => $feedbacks->total(),
            ]);
        }

        return view('feedback.index', compact('feedbacks', 'projects', 'modules', 'stats'));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);
        $project = Project::findOrFail($data['project_id']);
        $data['client_id'] = $project->client_id;
        $data['code'] = 'FBK-' . str_pad((string) ((ProjectFeedback::withTrashed()->max('id') ?? 0) + 1), 3, '0', STR_PAD_LEFT);

        $feedback = ProjectFeedback::create($data);

        return response()->json([
            'success' => true,
            'message' => "Feedback {$feedback->code} recorded.",
            'feedback' => $feedback,
        ]);
    }

    public function update(Request $request, ProjectFeedback $feedback): JsonResponse
    {
        $data = $this->validated($request);
        $project = Project::findOrFail($data['project_id']);
        $data['client_id'] = $project->client_id;

        $feedback->update($data);

        return response()->json([
            'success' => true,
            'message' => "Feedback {$feedback->code} updated.",
            'feedback' => $feedback,
        ]);
    }

    public function updateStatus(Request $request, ProjectFeedback $feedback): JsonResponse
    {
        $status = $request->validate([
            'status' => ['required', 'in:Open,In Review,Resolved,Approved'],
        ])['status'];

        $feedback->update(['status' => $status]);

        return response()->json([
            'success' => true,
            'message' => "{$feedback->code} marked as {$status}.",
        ]);
    }

    public function destroy(ProjectFeedback $feedback): JsonResponse
    {
        $feedback->delete();

        return response()->json([
            'success' => true,
            'message' => 'Feedback deleted.',
        ]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'project_module_id' => ['nullable', 'exists:project_modules,id'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:60'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'feedback_date' => ['required', 'date'],
            'comments' => ['required', 'string'],
            'action_taken' => ['nullable', 'string'],
            'status' => ['required', 'in:Open,In Review,Resolved,Approved'],
        ]);
    }
}
