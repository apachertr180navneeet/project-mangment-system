<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $setting = CompanySetting::current();

        return view('settings.index', compact('setting'));
    }

    public function update(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'gstin' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'website' => ['nullable', 'string', 'max:255'],
            'signatory_name' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ]);

        $setting = CompanySetting::first() ?? new CompanySetting();

        if ($request->boolean('remove_logo') && $setting->logo_path) {
            $oldPath = public_path($setting->logo_path);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }
            $data['logo_path'] = null;
        }

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $dir = public_path('uploads/branding');
            if (!File::isDirectory($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $filename = 'company-logo-' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $data['logo_path'] = 'uploads/branding/' . $filename;
        }

        unset($data['logo'], $data['remove_logo']);

        $setting->fill($data)->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Company settings saved.',
                'setting' => $setting,
                'logo_url' => $setting->logo_path ? asset($setting->logo_path) : null,
            ]);
        }

        return redirect()->route('settings.index')->with('success', 'Company settings saved.');
    }
}
