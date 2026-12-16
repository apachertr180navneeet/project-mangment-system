<?php

namespace App\Http\Controllers;

use App\Models\Master;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasterController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $type = in_array($request->get('type'), ['category', 'source', 'industry'], true)
            ? $request->get('type')
            : 'category';
        $query = Master::where('type', $type);

        if ($q = $request->get('q')) {
            $query->where('name', 'like', "%{$q}%");
        }
        if ($status = $request->get('status')) {
            $query->where('is_active', $status === 'active');
        }

        $items = $query->orderBy('name')->get();
        $counts = [
            'categories' => Master::where('type', 'category')->count(),
            'sources' => Master::where('type', 'source')->count(),
            'industries' => Master::where('type', 'industry')->count(),
            'active' => Master::where('type', $type)->where('is_active', true)->count(),
            'inactive' => Master::where('type', $type)->where('is_active', false)->count(),
        ];

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'tableHtml' => view('masters.partials.table', compact('items', 'type'))->render(),
                'counts' => $counts,
                'items' => $items,
                'activeOptions' => Master::where('type', $type)->where('is_active', true)->orderBy('name')->pluck('name'),
            ]);
        }

        return view('masters.index', compact('items', 'type', 'counts'));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:category,source,industry'],
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $master = Master::create([
            'type' => $data['type'],
            'name' => trim($data['name']),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Master item added.',
            'master' => $master,
        ]);
    }

    public function update(Request $request, Master $master): JsonResponse
    {
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $master->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Master item updated.',
            'master' => $master,
        ]);
    }

    public function destroy(Master $master): JsonResponse
    {
        $master->delete();

        return response()->json([
            'success' => true,
            'message' => 'Master item deleted.',
        ]);
    }
}
