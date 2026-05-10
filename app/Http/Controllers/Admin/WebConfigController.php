<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebConfig;
use App\Services\SiteSettingsService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class WebConfigController extends Controller
{
    public function __construct(
        private SiteSettingsService $settingsService
    ) {}

    /**
     * Show settings page (tabbed by group)
     */
    public function index(Request $request): View
    {
        $group = $request->get('group', 'general');
        $groups = WebConfig::select('group')->distinct()->pluck('group');
        $settings = WebConfig::where('group', $group)->orderBy('order')->get();

        return view('pages.admin.settings.index', compact('settings', 'groups', 'group'));
    }

    /**
     * Update settings
     */
    public function update(Request $request): RedirectResponse
    {
        $group = $request->input('_group', 'general');
        $settings = WebConfig::where('group', $group)->get();

        foreach ($settings as $setting) {
            $key = $setting->key;

            if ($setting->type === 'image') {
                // Handle file upload
                if ($request->hasFile("settings.{$key}")) {
                    $file = $request->file("settings.{$key}");
                    $path = $file->store('settings', 'public');

                    // Delete old file
                    if ($setting->value && Storage::disk('public')->exists($setting->value)) {
                        Storage::disk('public')->delete($setting->value);
                    }

                    $setting->update(['value' => $path]);
                }
            } elseif ($setting->type === 'boolean') {
                $setting->update(['value' => $request->has("settings.{$key}") ? 'true' : 'false']);
            } else {
                if ($request->has("settings.{$key}")) {
                    $setting->update(['value' => $request->input("settings.{$key}")]);
                }
            }
        }

        // Clear cache
        $this->settingsService->clearCache();

        return redirect()
            ->route('admin.settings.index', ['group' => $group])
            ->with('success', 'Pengaturan berhasil disimpan!');
    }

    /**
     * Delete an uploaded image and revert to null
     */
    public function deleteImage(Request $request): RedirectResponse|JsonResponse
    {
        $key = $request->input('key');
        $config = WebConfig::where('key', $key)->first();

        if ($config && $config->value && Storage::disk('public')->exists($config->value)) {
            Storage::disk('public')->delete($config->value);
        }

        $config?->update(['value' => null]);
        $this->settingsService->clearCache();

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Gambar berhasil dihapus.');
    }
}
