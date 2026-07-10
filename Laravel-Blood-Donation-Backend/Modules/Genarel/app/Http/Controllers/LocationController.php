<?php

namespace Modules\Genarel\Http\Controllers;

use Illuminate\Http\Request;
use Modules\User\Models\Zila;
use Modules\User\Models\Upazila;
use Illuminate\Routing\Controller;
use Modules\Dashboard\Http\Middleware\SuperAdminMiddleware;

class LocationController extends Controller {

    // Web Views for Management
    // Get all Zilas
    public function api_zilas() {
        $zilas = Zila::all(['id', 'name', 'bn_name']);
        return apiResponse(true, 200, "Zilas retrieved successfully", $zilas);
    }

    // Get Upazilas by Zila ID
    public function api_upazilas($zila_id) {
        $zila = Zila::with('upazilas:id,zila_id,name,bn_name')->find($zila_id);

        if (!$zila) {
            return apiResponse(false, 404, "Zila not found");
        }

        return apiResponse(true, 200, "Upazilas retrieved successfully", $zila->upazilas);
    }
    /**
     * Show all Zilas
     */
    public function zilas()
    {
        $zilas = Zila::withCount('upazilas')->orderBy('name')->get();
        return view('genarel::locations.zilas', compact('zilas'));
    }

    /**
     * Show form to create new Zila
     */
    public function createZila()
    {
        return view('genarel::locations.create-zila');
    }

    /**
     * Store new Zila
     */
    public function storeZila(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'bn_name' => 'required|string|max:255',
        ]);

        Zila::create($request->only(['name', 'bn_name']));

        return redirect()->route('locations.zilas')->with('success', 'Zila created successfully!');
    }

    /**
     * Show all Upazilas
     */
    public function upazilas()
    {
        $upazilas = Upazila::with('zila')->orderBy('name')->get();
        $zilas = Zila::orderBy('name')->get();
        return view('genarel::locations.upazilas', compact('upazilas', 'zilas'));
    }

    /**
     * Show form to create new Upazila
     */
    public function createUpazila()
    {
        $zilas = Zila::orderBy('name')->get();
        return view('genarel::locations.create-upazila', compact('zilas'));
    }

    /**
     * Store new Upazila
     */
    public function storeUpazila(Request $request)
    {
        $request->validate([
            'zila_id' => 'required|exists:zilas,id',
            'name' => 'required|string|max:255',
            'bn_name' => 'required|string|max:255',
        ]);

        Upazila::create($request->only(['zila_id', 'name', 'bn_name']));

        return redirect()->route('locations.upazilas')->with('success', 'Upazila created successfully!');
    }

    // API Methods (keep existing)
    public function apiZilas() {
        $zilas = Zila::all(['id', 'name', 'bn_name']);
        return apiResponse(true, 200, "Zilas retrieved successfully", $zilas);
    }

    public function apiUpazilas($zila_id) {
        $zila = Zila::with('upazilas:id,zila_id,name,bn_name')->find($zila_id);

        if (!$zila) {
            return apiResponse(false, 404, "Zila not found");
        }

        return apiResponse(true, 200, "Upazilas retrieved successfully", $zila->upazilas);
    }
}
