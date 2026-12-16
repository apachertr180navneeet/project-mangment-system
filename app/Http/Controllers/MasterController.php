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
        $type = $request->get('type', 'category');
        $items = Master::where('type', $type)->orderBy('name')->get();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'tableHtml' => view('masters.partials.table', compact('items'))->render(),
            ]);
        }

        return view('masters.index', compact('items', 'type'));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:category,source'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $master = Master::create([
            'type' => $data['type'],
            'name' => trim($data['name']),
            'is_active' => true,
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
