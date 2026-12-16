<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(): View
    {
        $packages = Package::latest()->get();

        return view('packages.index', compact('packages'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration' => ['nullable', 'string'],
            'features_text' => ['nullable', 'string'],
        ]);

        Package::create([
            'code' => 'PKG-' . str_pad((string) (Package::count() + 1), 3, '0', STR_PAD_LEFT),
            'name' => $data['name'],
            'category' => $data['category'],
            'price' => $data['price'],
            'duration' => $data['duration'] ?? '4 Weeks',
            'features' => array_values(array_filter(array_map('trim', explode(',', (string) ($data['features_text'] ?? ''))))),
        ]);

        return redirect()->route('packages.index')->with('success', 'Package added successfully.');
    }

    public function destroy(Package $package): RedirectResponse
    {
        $package->delete();

        return redirect()->route('packages.index')->with('success', 'Package removed.');
    }
}
