<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateHeroRequest;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HeroController extends Controller
{
    /**
     * Show the hero header editor form.
     */
    public function edit(): View
    {
        return view('admin.hero', [
            'hero' => SiteSetting::hero(),
        ]);
    }

    /**
     * Persist updated hero header settings and optional cover image.
     */
    public function update(UpdateHeroRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $currentImagePath = SiteSetting::query()->where('key', 'hero_image_path')->value('value');
        $newImagePath = is_string($currentImagePath) && $currentImagePath !== '' ? $currentImagePath : null;

        if ($request->boolean('reset_image') && $newImagePath !== null) {
            Storage::disk('public')->delete($newImagePath);
            $newImagePath = null;
        }

        if ($request->hasFile('hero_image')) {
            if ($newImagePath !== null) {
                Storage::disk('public')->delete($newImagePath);
            }
            $newImagePath = $request->file('hero_image')->store('hero', 'public');
        }

        SiteSetting::setMany([
            'hero_eyebrow' => trim($validated['hero_eyebrow']),
            'hero_title' => trim($validated['hero_title']),
            'hero_highlight' => filled($validated['hero_highlight'] ?? null) ? trim((string) $validated['hero_highlight']) : null,
            'hero_description' => trim($validated['hero_description']),
            'hero_badge_title' => trim($validated['hero_badge_title']),
            'hero_badge_subtitle' => trim($validated['hero_badge_subtitle']),
            'hero_image_path' => $newImagePath,
        ]);

        return redirect()
            ->route('admin.hero.edit')
            ->with('status', 'Header hero beranda berhasil diperbarui.');
    }

    /**
     * Reset all hero header fields and image back to official KSP defaults.
     */
    public function reset(): RedirectResponse
    {
        $currentImagePath = SiteSetting::query()->where('key', 'hero_image_path')->value('value');
        if (is_string($currentImagePath) && $currentImagePath !== '') {
            Storage::disk('public')->delete($currentImagePath);
        }

        SiteSetting::query()
            ->whereIn('key', array_keys(SiteSetting::heroDefaults()))
            ->delete();

        return redirect()
            ->route('admin.hero.edit')
            ->with('status', 'Header hero dikembalikan ke tampilan awal resmi.');
    }
}
