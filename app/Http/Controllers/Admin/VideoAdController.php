<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shared\VideoAd;
use App\Services\Shared\SortOrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class VideoAdController extends Controller
{
    /**
     * Display a listing of the video and GIF ads.
     */
    public function index(Request $request): View
    {
        $query = VideoAd::query();

        if ($request->filled('type') && in_array($request->type, ['video', 'gif'])) {
            $query->where('media_type', $request->type);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('title_ta', 'like', "%{$search}%")
                  ->orWhere('badge_text', 'like', "%{$search}%");
            });
        }

        $videoAds = $query->orderBy('sort_order', 'asc')->orderBy('id', 'desc')->get();

        $counts = [
            'total' => VideoAd::count(),
            'active' => VideoAd::where('is_active', true)->count(),
            'video' => VideoAd::where('media_type', 'video')->count(),
            'gif' => VideoAd::where('media_type', 'gif')->count(),
        ];

        return view('admin.video-ads.index', compact('videoAds', 'counts'));
    }

    /**
     * Store a newly created video or GIF ad.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'title_ta' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'subtitle_ta' => ['nullable', 'string', 'max:1000'],
            'badge_text' => ['nullable', 'string', 'max:100'],
            'badge_text_ta' => ['nullable', 'string', 'max:100'],
            'media_type' => ['required', 'in:video,gif'],
            'media_file' => ['nullable', 'file', 'mimes:gif,mp4,webm,mov,ogg,m4v', 'max:102400'],
            'external_url' => ['nullable', 'string', 'max:500'],
            'poster_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:10240'],
            'button_text' => ['nullable', 'string', 'max:100'],
            'button_text_ta' => ['nullable', 'string', 'max:100'],
            'button_link' => ['nullable', 'string', 'max:500'],
            'placement' => ['required', 'in:home_featured,floating_corner,both'],
            'sort_order' => ['nullable', 'integer'],
            'is_muted' => ['nullable', 'boolean'],
            'is_loop' => ['nullable', 'boolean'],
            'is_autoplay' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $mediaPath = null;
        $mediaType = $validated['media_type'];

        // Handle Media File Upload (GIF or Video)
        if ($request->hasFile('media_file')) {
            $adsDir = public_path('assets/ads');
            if (!file_exists($adsDir)) {
                mkdir($adsDir, 0755, true);
            }

            $file = $request->file('media_file');
            $ext = strtolower($file->getClientOriginalExtension());
            if ($ext === 'gif') {
                $mediaType = 'gif';
            } elseif (in_array($ext, ['mp4', 'webm', 'mov', 'ogg', 'm4v'])) {
                $mediaType = 'video';
            }

            $filename = 'ad-' . $mediaType . '-' . time() . '-' . Str::random(5) . '.' . $ext;
            $file->move($adsDir, $filename);
            $mediaPath = 'assets/ads/' . $filename;
        }

        // Handle Poster Image Upload
        $posterPath = null;
        if ($request->hasFile('poster_file')) {
            $postersDir = public_path('assets/ads/posters');
            if (!file_exists($postersDir)) {
                mkdir($postersDir, 0755, true);
            }

            $poster = $request->file('poster_file');
            $posterName = 'poster-' . time() . '-' . Str::random(5) . '.' . $poster->getClientOriginalExtension();
            $poster->move($postersDir, $posterName);
            $posterPath = 'assets/ads/posters/' . $posterName;
        }

        VideoAd::create([
            'title' => $validated['title'],
            'title_ta' => $validated['title_ta'] ?? null,
            'subtitle' => $validated['subtitle'] ?? null,
            'subtitle_ta' => $validated['subtitle_ta'] ?? null,
            'badge_text' => $validated['badge_text'] ?? null,
            'badge_text_ta' => $validated['badge_text_ta'] ?? null,
            'media_type' => $mediaType,
            'media_path' => $mediaPath,
            'external_url' => $validated['external_url'] ?? null,
            'poster_path' => $posterPath,
            'button_text' => $validated['button_text'] ?? 'Shop Now',
            'button_text_ta' => $validated['button_text_ta'] ?? 'இப்போதே வாங்குங்கள்',
            'button_link' => $validated['button_link'] ?? '/products',
            'placement' => $validated['placement'],
            'sort_order' => SortOrderService::resolveStoreOrder(
                VideoAd::class,
                isset($validated['sort_order']) && $validated['sort_order'] !== '' ? (int) $validated['sort_order'] : null
            ),
            'is_muted' => $request->boolean('is_muted', true),
            'is_loop' => $request->boolean('is_loop', true),
            'is_autoplay' => $request->boolean('is_autoplay', true),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.video-ads.index')->with('success', 'Video / GIF Ad created successfully.');
    }

    /**
     * Update the specified video or GIF ad.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        $videoAd = VideoAd::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'title_ta' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'subtitle_ta' => ['nullable', 'string', 'max:1000'],
            'badge_text' => ['nullable', 'string', 'max:100'],
            'badge_text_ta' => ['nullable', 'string', 'max:100'],
            'media_type' => ['required', 'in:video,gif'],
            'media_file' => ['nullable', 'file', 'mimes:gif,mp4,webm,mov,ogg,m4v', 'max:102400'],
            'external_url' => ['nullable', 'string', 'max:500'],
            'poster_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,svg', 'max:10240'],
            'button_text' => ['nullable', 'string', 'max:100'],
            'button_text_ta' => ['nullable', 'string', 'max:100'],
            'button_link' => ['nullable', 'string', 'max:500'],
            'placement' => ['required', 'in:home_featured,floating_corner,both'],
            'sort_order' => ['nullable', 'integer'],
            'is_muted' => ['nullable', 'boolean'],
            'is_loop' => ['nullable', 'boolean'],
            'is_autoplay' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $mediaType = $validated['media_type'];

        // If new media uploaded
        if ($request->hasFile('media_file')) {
            if ($videoAd->media_path && file_exists(public_path($videoAd->media_path))) {
                @unlink(public_path($videoAd->media_path));
            }

            $adsDir = public_path('assets/ads');
            if (!file_exists($adsDir)) {
                mkdir($adsDir, 0755, true);
            }

            $file = $request->file('media_file');
            $ext = strtolower($file->getClientOriginalExtension());
            if ($ext === 'gif') {
                $mediaType = 'gif';
            } elseif (in_array($ext, ['mp4', 'webm', 'mov', 'ogg', 'm4v'])) {
                $mediaType = 'video';
            }

            $filename = 'ad-' . $mediaType . '-' . time() . '-' . Str::random(5) . '.' . $ext;
            $file->move($adsDir, $filename);
            $videoAd->media_path = 'assets/ads/' . $filename;
        }

        // If new poster uploaded
        if ($request->hasFile('poster_file')) {
            if ($videoAd->poster_path && file_exists(public_path($videoAd->poster_path))) {
                @unlink(public_path($videoAd->poster_path));
            }

            $postersDir = public_path('assets/ads/posters');
            if (!file_exists($postersDir)) {
                mkdir($postersDir, 0755, true);
            }

            $poster = $request->file('poster_file');
            $posterName = 'poster-' . time() . '-' . Str::random(5) . '.' . $poster->getClientOriginalExtension();
            $poster->move($postersDir, $posterName);
            $videoAd->poster_path = 'assets/ads/posters/' . $posterName;
        }

        $videoAd->update([
            'title' => $validated['title'],
            'title_ta' => $validated['title_ta'] ?? null,
            'subtitle' => $validated['subtitle'] ?? null,
            'subtitle_ta' => $validated['subtitle_ta'] ?? null,
            'badge_text' => $validated['badge_text'] ?? null,
            'badge_text_ta' => $validated['badge_text_ta'] ?? null,
            'media_type' => $mediaType,
            'external_url' => $validated['external_url'] ?? null,
            'button_text' => $validated['button_text'] ?? 'Shop Now',
            'button_text_ta' => $validated['button_text_ta'] ?? 'இப்போதே வாங்குங்கள்',
            'button_link' => $validated['button_link'] ?? '/products',
            'placement' => $validated['placement'],
            'sort_order' => SortOrderService::resolveUpdateOrder(
                $videoAd,
                isset($validated['sort_order']) && $validated['sort_order'] !== '' ? (int) $validated['sort_order'] : null
            ),
            'is_muted' => $request->boolean('is_muted', true),
            'is_loop' => $request->boolean('is_loop', true),
            'is_autoplay' => $request->boolean('is_autoplay', true),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.video-ads.index')->with('success', 'Video / GIF Ad updated successfully.');
    }

    /**
     * Remove the specified video or GIF ad.
     */
    public function destroy($id): RedirectResponse
    {
        $videoAd = VideoAd::findOrFail($id);

        if ($videoAd->media_path && file_exists(public_path($videoAd->media_path))) {
            @unlink(public_path($videoAd->media_path));
        }

        if ($videoAd->poster_path && file_exists(public_path($videoAd->poster_path))) {
            @unlink(public_path($videoAd->poster_path));
        }

        $videoAd->delete();

        return redirect()->route('admin.video-ads.index')->with('success', 'Ad deleted successfully.');
    }

    /**
     * Fast toggle active status.
     */
    public function toggleStatus($id): RedirectResponse
    {
        $videoAd = VideoAd::findOrFail($id);
        $videoAd->is_active = !$videoAd->is_active;
        $videoAd->save();

        $statusText = $videoAd->is_active ? 'activated' : 'deactivated';

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_active' => $videoAd->is_active,
                'status' => $videoAd->is_active ? 'active' : 'inactive',
                'label' => $videoAd->is_active ? 'Active' : 'Inactive',
                'message' => "Ad has been {$statusText}."
            ]);
        }

        return redirect()->route('admin.video-ads.index')->with('success', "Ad has been {$statusText}.");
    }
}
