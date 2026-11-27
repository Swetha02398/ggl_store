<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shared\PromoSection;
use App\Models\Shared\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PromoSectionController extends Controller
{
    public function index(): View
    {
        $sections = PromoSection::orderBy('sort_order', 'asc')->get();
        $videoUrl = Setting::get('promo_video_url', 'https://www.youtube.com/embed/ScMzIvxBSi4');
        $videoTitle = Setting::get('promo_video_title', 'The Journey of Pure Leaves & Traditional Oils');

        return view('admin.promo-sections.index', compact('sections', 'videoUrl', 'videoTitle'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $section = PromoSection::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $section->update([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', false),
        ]);

        return back()->with('success', "Section '{$section->title}' updated successfully.");
    }

    public function updateVideo(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'promo_video_url' => ['required', 'url', 'max:255'],
            'promo_video_title' => ['nullable', 'string', 'max:255'],
        ]);

        Setting::set('promo_video_url', $validated['promo_video_url']);
        Setting::set('promo_video_title', $validated['promo_video_title'] ?? 'The Journey of Pure Leaves');

        return back()->with('success', 'Promotional video configuration saved.');
    }
}
