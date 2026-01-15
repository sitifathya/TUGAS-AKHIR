<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $items = \App\Models\PortfolioItem::with('service')->get()->groupBy(function($item) {
            return $item->service ? $item->service->category : 'Umum';
        });
        return view('admin.portfolio.index', compact('items'));
    }

    public function create()
    {
        $services = \App\Models\Service::all()->groupBy('category');
        return view('admin.portfolio.create', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'makeup_look' => 'nullable|string|max:255',
            'service_id' => 'nullable|exists:services,id',
            'image' => 'required|image|max:10240', // 10MB max
            'is_featured' => 'nullable|boolean',
            'show_on_portfolio' => 'nullable|boolean',
        ]);

        // Handle Checkboxes (if missing from request, means false)
        $validated['is_featured'] = $request->has('is_featured');
        $validated['show_on_portfolio'] = $request->has('show_on_portfolio');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('portfolio', 'public');
            $validated['image_path'] = $path;
        }

        \App\Models\PortfolioItem::create($validated);

        return redirect()->route('admin.portfolio.index')->with('success', 'Portfolio item added.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $portfolio = \App\Models\PortfolioItem::findOrFail($id);
        $services = \App\Models\Service::all()->groupBy('category');
        return view('admin.portfolio.edit', compact('portfolio', 'services'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $portfolio = \App\Models\PortfolioItem::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'makeup_look' => 'nullable|string|max:255',
            'service_id' => 'nullable|exists:services,id',
            'image' => 'nullable|image|max:10240', // Image is optional during update
            'is_featured' => 'nullable|boolean',
            'show_on_portfolio' => 'nullable|boolean',
        ]);

        // Handle Checkboxes (Always set explicitly because unchecked checkboxes are not sent)
        $validated['is_featured'] = $request->has('is_featured');
        $validated['show_on_portfolio'] = $request->has('show_on_portfolio');

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($portfolio->image_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($portfolio->image_path);
            }
            $path = $request->file('image')->store('portfolio', 'public');
            $validated['image_path'] = $path;
        }

        $validated['is_featured'] = $request->has('is_featured');

        $portfolio->update($validated);

        return redirect()->route('admin.portfolio.index')->with('success', 'Portfolio item updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $portfolio = \App\Models\PortfolioItem::findOrFail($id);

        // Delete image from storage
        if ($portfolio->image_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($portfolio->image_path);
        }

        $portfolio->delete();

        return redirect()->route('admin.portfolio.index')->with('success', 'Portfolio item deleted.');
    }
}
