<?php

namespace Modules\Genarel\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Modules\Genarel\Models\HeroSlider;
use Modules\User\Models\Zila;
use Modules\User\Models\Upazila;

class HeroSliderController extends Controller
{
    /**
     * Display a listing of the hero sliders.
     */
    public function index()
    {
        $sliders = HeroSlider::with(['zila', 'upazila'])->orderBy('order')->latest()->get();
        return view('genarel::hero-sliders.index', compact('sliders'));
    }

    /**
     * Show the form for creating a new hero slider.
     */
    public function create()
    {
        $zilas = Zila::orderBy('name')->get();
        $upazilas = Upazila::orderBy('name')->get();
        return view('genarel::hero-sliders.create', compact('zilas', 'upazilas'));
    }

    /**
     * Store a newly created hero slider.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'zila_id' => 'nullable|exists:zilas,id',
            'upazila_id' => 'nullable|exists:upazilas,id',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('hero-sliders', 'public');
            $validated['image'] = $imagePath;
        }

        $validated['is_active'] = $request->has('is_active') ? true : false;
        $validated['order'] = $request->order ?? (HeroSlider::max('order') ?? 0) + 1;

        HeroSlider::create($validated);

        return redirect()->route('hero-sliders.index')
            ->with('success', 'Hero slider created successfully!');
    }

    /**
     * Show the form for editing the specified hero slider.
     */
    public function edit($id)
    {
        $slider = HeroSlider::findOrFail($id);
        $zilas = Zila::orderBy('name')->get();
        $upazilas = Upazila::orderBy('name')->get();
        return view('genarel::hero-sliders.edit', compact('slider', 'zilas', 'upazilas'));
    }

    /**
     * Update the specified hero slider.
     */
    public function update(Request $request, $id)
    {
        $slider = HeroSlider::findOrFail($id);

        $validated = $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'zila_id' => 'nullable|exists:zilas,id',
            'upazila_id' => 'nullable|exists:upazilas,id',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($slider->image) {
                Storage::disk('public')->delete($slider->image);
            }
            $imagePath = $request->file('image')->store('hero-sliders', 'public');
            $validated['image'] = $imagePath;
        }

        $validated['is_active'] = $request->has('is_active') ? true : false;

        $slider->update($validated);

        return redirect()->route('hero-sliders.index')
            ->with('success', 'Hero slider updated successfully!');
    }

    /**
     * Remove the specified hero slider.
     */
    public function destroy($id)
    {
        $slider = HeroSlider::findOrFail($id);

        // Delete image from storage
        if ($slider->image) {
            Storage::disk('public')->delete($slider->image);
        }

        $slider->delete();

        return redirect()->route('hero-sliders.index')
            ->with('success', 'Hero slider deleted successfully!');
    }

    /**
     * API: Get all hero slider images based on authenticated user's location
     * Requires authentication via Sanctum
     * Returns: sliders for user's upazila (if set) + sliders for user's zila + global sliders
     */
    public function getAllImages(Request $request)
    {
        $user = Auth::guard('sanctum')->user();

        if (!$user) {
            return apiResponse(false, 401, 'Unauthorized. Authentication required.', []);
        }

        $query = HeroSlider::where('is_active', true);

        // Filter by user's location: show upazila-specific + zila-specific + global sliders
        if ($user->upazila_id) {
            // User has upazila: show upazila-specific + zila-specific + global
            $query->where(function($q) use ($user) {
                // Sliders specific to user's upazila
                $q->where('upazila_id', $user->upazila_id)
                  // Or sliders specific to user's zila (but no upazila specified)
                  ->orWhere(function($q2) use ($user) {
                      $q2->where('zila_id', $user->zila_id)
                         ->whereNull('upazila_id');
                  })
                  // Or sliders with no location (global sliders)
                  ->orWhere(function($q3) {
                      $q3->whereNull('zila_id')
                         ->whereNull('upazila_id');
                  });
            });
        }
        // User only has zila (no upazila): show zila-specific + global
        elseif ($user->zila_id) {
            $query->where(function($q) use ($user) {
                // Sliders specific to user's zila
                $q->where(function($q2) use ($user) {
                    $q2->where('zila_id', $user->zila_id)
                       ->whereNull('upazila_id');
                })
                // Or sliders with no location (global sliders)
                ->orWhere(function($q3) {
                    $q3->whereNull('zila_id')
                       ->whereNull('upazila_id');
                });
            });
        }
        // User has no location: show only global sliders
        else {
            $query->whereNull('zila_id')
                  ->whereNull('upazila_id');
        }

        $sliders = $query->with(['zila:id,name', 'upazila:id,name'])
            ->orderBy('order')
            ->get()
            ->map(function ($slider) {
                return [
                    'id' => $slider->id,
                    'image_url' => $slider->image_url,
                    'order' => $slider->order,
                    'zila' => $slider->zila ? $slider->zila->name : null,
                    'upazila' => $slider->upazila ? $slider->upazila->name : null,
                ];
            });

        return apiResponse(true, 200, 'Hero slider images fetched successfully', $sliders);
    }
}

