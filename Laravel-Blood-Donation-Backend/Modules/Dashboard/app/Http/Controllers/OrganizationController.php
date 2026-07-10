<?php

namespace Modules\Dashboard\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Admin\Models\Organization;
use Modules\User\Models\Zila;
use Modules\User\Models\Upazila;
use Illuminate\Support\Facades\Storage;

class OrganizationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $organizations = Organization::with(['zila', 'upazila'])->latest()->paginate(15);
        return view('dashboard::organizations.index', compact('organizations'));
    }

    public function create()
    {
        $zilas = Zila::all();
        return view('dashboard::organizations.create', compact('zilas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'details' => 'nullable|string',
            'img' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'zila_id' => 'required|exists:zilas,id',
            'upazila_id' => 'required|exists:upazilas,id',
        ]);

        if ($request->hasFile('img')) {
            $validated['img'] = $request->file('img')->store('organizations', 'public');
        }

        Organization::create($validated);

        return redirect()->route('organizations.index')->with('success', 'Organization created successfully.');
    }

    public function edit(Organization $organization)
    {
        $zilas = Zila::all();
        $upazilas = Upazila::where('zila_id', $organization->zila_id)->get();
        return view('dashboard::organizations.edit', compact('organization', 'zilas', 'upazilas'));
    }

    public function update(Request $request, Organization $organization)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'details' => 'nullable|string',
            'img' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'zila_id' => 'required|exists:zilas,id',
            'upazila_id' => 'required|exists:upazilas,id',
        ]);

        if ($request->hasFile('img')) {
            // Delete old image
            if ($organization->img) {
                Storage::disk('public')->delete($organization->img);
            }
            $validated['img'] = $request->file('img')->store('organizations', 'public');
        }

        $organization->update($validated);

        return redirect()->route('organizations.index')->with('success', 'Organization updated successfully.');
    }

    public function destroy(Organization $organization)
    {
        if ($organization->img) {
            Storage::disk('public')->delete($organization->img);
        }
        $organization->delete();

        return redirect()->route('organizations.index')->with('success', 'Organization deleted successfully.');
    }

    public function getUpazilas(Request $request)
    {
        $upazilas = Upazila::where('zila_id', $request->zila_id)->get();
        return response()->json($upazilas);
    }
}
