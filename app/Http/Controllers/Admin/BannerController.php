<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shared\Banner;
use App\Services\Shared\SortOrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(Request $request): View
    {
        $query = Banner::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('title_ta', 'like', "%{$search}%")
                  ->orWhere('subtitle', 'like', "%{$search}%")
                  ->orWhere('badge_text', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $banners = $query->orderBy('sort_order', 'asc')->get();
        return view('admin.banners.index', compact('banners'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'title_ta' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'subtitle_ta' => ['nullable', 'string', 'max:500'],
            'badge_text' => ['nullable', 'string', 'max:100'],
            'button_text' => ['required', 'string', 'max:100'],
            'button_text_ta' => ['nullable', 'string', 'max:100'],
            'button_link' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'image' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,mp4,webm,mov', 'max:51200'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $bannerDir = public_path('assets/banners');
            if (!file_exists($bannerDir)) {
                mkdir($bannerDir, 0755, true);
            }
            $file = $request->file('image');
            $filename = 'banner-' . time() . '-' . Str::random(4) . '.' . $file->getClientOriginalExtension();
            $file->move($bannerDir, $filename);
            $imagePath = 'assets/banners/' . $filename;
        }

        $sortOrder = SortOrderService::resolveStoreOrder(
            Banner::class,
            isset($validated['sort_order']) && $validated['sort_order'] !== '' ? (int) $validated['sort_order'] : null
        );

        Banner::create([
            'title' => $validated['title'],
            'title_ta' => $validated['title_ta'] ?? null,
            'subtitle' => $validated['subtitle'] ?? null,
            'subtitle_ta' => $validated['subtitle_ta'] ?? null,
            'badge_text' => $validated['badge_text'] ?? null,
            'button_text' => $validated['button_text'],
            'button_text_ta' => $validated['button_text_ta'] ?? null,
            'button_link' => $validated['button_link'],
            'sort_order' => $sortOrder,
            'image_path' => $imagePath,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.banners.index')->with('success', 'Hero banner created successfully.');
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $banner = Banner::findOrFail($id);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'title_ta' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'subtitle_ta' => ['nullable', 'string', 'max:500'],
            'badge_text' => ['nullable', 'string', 'max:100'],
            'button_text' => ['required', 'string', 'max:100'],
            'button_text_ta' => ['nullable', 'string', 'max:100'],
            'button_link' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
            'image' => ['nullable', 'file', 'mimes:jpeg,png,jpg,webp,svg,mp4,webm,mov', 'max:51200'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            if ($banner->image_path && file_exists(public_path($banner->image_path))) {
                @unlink(public_path($banner->image_path));
            }
            if ($banner->image_path && Storage::disk('public')->exists($banner->image_path)) {
                Storage::disk('public')->delete($banner->image_path);
            }
            $bannerDir = public_path('assets/banners');
            if (!file_exists($bannerDir)) {
                mkdir($bannerDir, 0755, true);
            }
            $file = $request->file('image');
            $filename = 'banner-' . time() . '-' . Str::random(4) . '.' . $file->getClientOriginalExtension();
            $file->move($bannerDir, $filename);
            $banner->image_path = 'assets/banners/' . $filename;
        }

        $sortOrder = SortOrderService::resolveUpdateOrder(
            $banner,
            isset($validated['sort_order']) && $validated['sort_order'] !== '' ? (int) $validated['sort_order'] : null
        );

        $banner->update([
            'title' => $validated['title'],
            'title_ta' => $validated['title_ta'] ?? null,
            'subtitle' => $validated['subtitle'] ?? null,
            'subtitle_ta' => $validated['subtitle_ta'] ?? null,
            'badge_text' => $validated['badge_text'] ?? null,
            'button_text' => $validated['button_text'],
            'button_text_ta' => $validated['button_text_ta'] ?? null,
            'button_link' => $validated['button_link'],
            'sort_order' => $sortOrder,
            'is_active' => $request->boolean('is_active', false),
        ]);

        return redirect()->route('admin.banners.index')->with('success', 'Hero banner updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        $banner = Banner::findOrFail($id);
        if ($banner->image_path && file_exists(public_path($banner->image_path))) {
            @unlink(public_path($banner->image_path));
        }
        if ($banner->image_path && Storage::disk('public')->exists($banner->image_path)) {
            Storage::disk('public')->delete($banner->image_path);
        }
        $banner->delete();

        return redirect()->route('admin.banners.index')->with('success', 'Hero banner removed.');
    }

    public function toggleStatus(int $id, Request $request)
    {
        $banner = Banner::findOrFail($id);
        $banner->is_active = !$banner->is_active;
        $banner->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_active' => $banner->is_active,
                'status' => $banner->is_active ? 'active' : 'inactive',
                'label' => $banner->is_active ? 'Active' : 'Inactive',
                'message' => "Banner status set to " . ($banner->is_active ? 'Active' : 'Inactive') . "."
            ]);
        }

        return back()->with('success', "Banner {$banner->title} is now " . ($banner->is_active ? 'Active' : 'Inactive') . ".");
    }
}
