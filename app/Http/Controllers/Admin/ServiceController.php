<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $coreServices = \App\Models\Service::where('category', '!=', 'Additional')->orderBy('category')->get();
        $additionalServices = \App\Models\Service::where('category', 'Additional')->get();
        
        return view('admin.services.index', compact('coreServices', 'additionalServices'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.services.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            // 'duration_minutes' => 'required|integer|min:1', // Removed from UI
        ]);

        $validated['duration_minutes'] = 0; // Default value since it's required in DB

        \App\Models\Service::create($validated);

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(\App\Models\Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, \App\Models\Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            // 'duration_minutes' => 'required|integer|min:1', // Removed from UI
        ]);

        $service->update($validated);

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(\App\Models\Service $service)
    {
        // Check if service has bookings? Maybe prevent delete if bookings exist?
        // For now, cascade delete or just delete.
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully.');
    }
}
