<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shared\PromoSection;
use App\Models\Shared\Setting;
use App\Services\Shared\SortOrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PromoSectionController extends Controller
{
    public function index(): View
    {
        $sections = PromoSection::orderBy('sort_order', 'asc')->get();
        $videoUrl = Setting::get('promo_video_url', 'https://www.youtube.com/embed/2GwQtQT3yAA');
        $videoFile = Setting::get('promo_video_file', '');
        $videoPoster = Setting::get('promo_video_poster', '');
        $videoTitle = Setting::get('promo_video_title', 'Traditional Wood Pressed Chekku Oil Extraction');
        $videoTitleTa = Setting::get('promo_video_title_ta', 'பாரம்பரிய மரச்செக்கு எண்ணெய் தயாரிப்பு முறை');
        $videoBadge = Setting::get('promo_video_badge', 'Behind the Harvest');
        $videoBadgeTa = Setting::get('promo_video_badge_ta', 'பாரம்பரிய தயாரிப்பு');
        $videoSubtitle = Setting::get('promo_video_subtitle', 'Discover our traditional wood chekku oil mills and organic leaf estates in Tamil Nadu.');
        $videoSubtitleTa = Setting::get('promo_video_subtitle_ta', 'தமிழ்நாட்டில் உள்ள எங்கள் பாரம்பரிய மரச்செக்கு ஆலைகள் மற்றும் இயற்கை எஸ்டேட்களைக் கண்டறியுங்கள்.');
        $videoLink = Setting::get('promo_video_link', '');
        $videoButtonText = Setting::get('promo_video_button_text', 'Shop Pure Products');
        $videoButtonTextTa = Setting::get('promo_video_button_text_ta', 'பொருட்களைப் பார்க்க');
        $videoAutoplay = (bool) Setting::get('promo_video_autoplay', false);
        $videoLoop = (bool) Setting::get('promo_video_loop', true);
        $videoMuted = (bool) Setting::get('promo_video_muted', true);
        $videoControls = (bool) Setting::get('promo_video_controls', true);
        $videoEnabled = (bool) Setting::get('promo_video_enabled', true);

        return view('admin.promo-sections.index', compact(
            'sections',
            'videoUrl',
            'videoFile',
            'videoPoster',
            'videoTitle',
            'videoTitleTa',
            'videoBadge',
            'videoBadgeTa',
            'videoSubtitle',
            'videoSubtitleTa',
            'videoLink',
            'videoButtonText',
            'videoButtonTextTa',
            'videoAutoplay',
            'videoLoop',
            'videoMuted',
            'videoControls',
            'videoEnabled'
        ));
    }

    public function create(): View
    {
        $nextOrder = (PromoSection::max('sort_order') ?? 0) + 1;
        return view('admin.promo-sections.create', compact('nextOrder'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'title_ta' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'subtitle_ta' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slugBase = !empty($validated['slug']) 
            ? Str::slug($validated['slug']) 
            : Str::slug($validated['title']);

        if (empty($slugBase)) {
            $slugBase = 'showcase-' . time();
        }

        $slug = $slugBase;
        $counter = 1;
        while (PromoSection::where('slug', $slug)->exists()) {
            $slug = $slugBase . '-' . $counter;
            $counter++;
        }

        $sortOrder = SortOrderService::resolveStoreOrder(
            PromoSection::class,
            isset($validated['sort_order']) && $validated['sort_order'] !== '' ? (int) $validated['sort_order'] : null
        );

        $section = PromoSection::create([
            'title' => $validated['title'],
            'title_ta' => $validated['title_ta'] ?? null,
            'subtitle' => $validated['subtitle'] ?? null,
            'subtitle_ta' => $validated['subtitle_ta'] ?? null,
            'type' => $validated['type'] ?: 'featured',
            'slug' => $slug,
            'sort_order' => $sortOrder,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.promo-sections.index')
            ->with('success', "Showcase section '{$section->title}' added successfully.");
    }

    public function edit($id): View
    {
        $section = PromoSection::findOrFail($id);
        return view('admin.promo-sections.edit', compact('section'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $section = PromoSection::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'title_ta' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'subtitle_ta' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $sortOrder = SortOrderService::resolveUpdateOrder(
            $section,
            isset($validated['sort_order']) && $validated['sort_order'] !== '' ? (int) $validated['sort_order'] : null
        );

        $updateData = [
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'sort_order' => $sortOrder,
            'is_active' => $request->boolean('is_active', false),
        ];

        if ($request->has('title_ta')) {
            $updateData['title_ta'] = $validated['title_ta'] ?? null;
        }
        if ($request->has('subtitle_ta')) {
            $updateData['subtitle_ta'] = $validated['subtitle_ta'] ?? null;
        }
        if ($request->has('type')) {
            $updateData['type'] = $validated['type'] ?: $section->type;
        }
        if (!empty($validated['slug']) && $validated['slug'] !== $section->slug) {
            $newSlug = Str::slug($validated['slug']);
            if (!PromoSection::where('slug', $newSlug)->where('id', '!=', $section->id)->exists()) {
                $updateData['slug'] = $newSlug;
            }
        }

        $section->update($updateData);

        return redirect()->route('admin.promo-sections.index')
            ->with('success', "Section '{$section->title}' updated successfully.");
    }

    public function destroy($id): RedirectResponse
    {
        $section = PromoSection::findOrFail($id);
        $title = $section->title;
        $section->delete();

        return redirect()->route('admin.promo-sections.index')
            ->with('success', "Section '{$title}' removed successfully.");
    }

    public function updateVideo(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'promo_video_url' => ['nullable', 'string', 'max:500'],
            'video_file' => ['nullable', 'file', 'mimes:mp4,webm,ogg,mov,m4v', 'max:40960'], // 40MB limit
            'poster_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,avif', 'max:5120'], // 5MB limit
            'promo_video_title' => ['nullable', 'string', 'max:255'],
            'promo_video_title_ta' => ['nullable', 'string', 'max:255'],
            'promo_video_badge' => ['nullable', 'string', 'max:150'],
            'promo_video_badge_ta' => ['nullable', 'string', 'max:150'],
            'promo_video_subtitle' => ['nullable', 'string', 'max:500'],
            'promo_video_subtitle_ta' => ['nullable', 'string', 'max:500'],
            'promo_video_link' => ['nullable', 'string', 'max:500'],
            'promo_video_button_text' => ['nullable', 'string', 'max:150'],
            'promo_video_button_text_ta' => ['nullable', 'string', 'max:150'],
        ]);

        // 1. Handle Video File Upload
        if ($request->hasFile('video_file')) {
            $file = $request->file('video_file');
            $uploadDir = public_path('assets/videos');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            // Remove previous uploaded video if exists
            $oldFile = Setting::get('promo_video_file');
            if ($oldFile && file_exists(public_path($oldFile))) {
                @unlink(public_path($oldFile));
            }

            $extension = $file->getClientOriginalExtension();
            $filename = 'banner-ad-video-' . time() . '-' . Str::random(6) . '.' . $extension;
            $file->move($uploadDir, $filename);
            Setting::set('promo_video_file', 'assets/videos/' . $filename);
        }

        // 2. Handle Poster Thumbnail Upload
        if ($request->hasFile('poster_file')) {
            $file = $request->file('poster_file');
            $uploadDir = public_path('assets/videos');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $oldPoster = Setting::get('promo_video_poster');
            if ($oldPoster && file_exists(public_path($oldPoster))) {
                @unlink(public_path($oldPoster));
            }

            $filename = 'poster-' . time() . '-' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            Setting::set('promo_video_poster', 'assets/videos/' . $filename);
        }

        // 3. Handle URL (Convert YouTube watch to embed if needed)
        if (!empty($validated['promo_video_url'])) {
            $formattedUrl = $this->formatEmbedUrl($validated['promo_video_url']);
            Setting::set('promo_video_url', $formattedUrl);
        } elseif (!$request->hasFile('video_file') && !Setting::get('promo_video_file') && empty(Setting::get('promo_video_url'))) {
            Setting::set('promo_video_url', 'https://www.youtube.com/embed/2GwQtQT3yAA');
        }

        // 4. Handle text & multilingual settings
        if (isset($validated['promo_video_title'])) {
            Setting::set('promo_video_title', $validated['promo_video_title']);
        }
        if (isset($validated['promo_video_title_ta'])) {
            Setting::set('promo_video_title_ta', $validated['promo_video_title_ta']);
        }
        if (isset($validated['promo_video_badge'])) {
            Setting::set('promo_video_badge', $validated['promo_video_badge']);
        }
        if (isset($validated['promo_video_badge_ta'])) {
            Setting::set('promo_video_badge_ta', $validated['promo_video_badge_ta']);
        }
        if (isset($validated['promo_video_subtitle'])) {
            Setting::set('promo_video_subtitle', $validated['promo_video_subtitle']);
        }
        if (isset($validated['promo_video_subtitle_ta'])) {
            Setting::set('promo_video_subtitle_ta', $validated['promo_video_subtitle_ta']);
        }
        if (isset($validated['promo_video_link'])) {
            Setting::set('promo_video_link', $validated['promo_video_link']);
        }
        if (isset($validated['promo_video_button_text'])) {
            Setting::set('promo_video_button_text', $validated['promo_video_button_text']);
        }
        if (isset($validated['promo_video_button_text_ta'])) {
            Setting::set('promo_video_button_text_ta', $validated['promo_video_button_text_ta']);
        }

        // 5. Flags / Options
        Setting::set('promo_video_autoplay', $request->has('promo_video_autoplay') ? '1' : '0');
        Setting::set('promo_video_loop', $request->has('promo_video_loop') ? '1' : '0');
        Setting::set('promo_video_muted', $request->has('promo_video_muted') ? '1' : '0');
        Setting::set('promo_video_controls', $request->has('promo_video_controls') ? '1' : '0');
        Setting::set('promo_video_enabled', $request->has('promo_video_enabled') ? '1' : '0');

        return back()->with('success', 'Promotional & Banner Ads Video configuration updated successfully.');
    }

    public function removeVideoFile(): RedirectResponse
    {
        $oldFile = Setting::get('promo_video_file');
        if ($oldFile && file_exists(public_path($oldFile))) {
            @unlink(public_path($oldFile));
        }
        Setting::set('promo_video_file', '');

        return back()->with('success', 'Uploaded video removed. Storefront will now use the embed video URL.');
    }

    public function removePosterFile(): RedirectResponse
    {
        $oldPoster = Setting::get('promo_video_poster');
        if ($oldPoster && file_exists(public_path($oldPoster))) {
            @unlink(public_path($oldPoster));
        }
        Setting::set('promo_video_poster', '');

        return back()->with('success', 'Video thumbnail poster removed.');
    }

    private function formatEmbedUrl(string $url): string
    {
        $trimmed = trim($url);

        // YouTube watch URL or youtu.be short URL
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i', $trimmed, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        // Vimeo URL
        if (preg_match('/vimeo\.com\/(?:channels\/(?:\w+\/)?|groups\/([^\/]*)\/videos\/|album\/(\d+)\/video\/|)(\d+)/i', $trimmed, $matches)) {
            return 'https://player.vimeo.com/video/' . $matches[3];
        }

        return $trimmed;
    }
}
