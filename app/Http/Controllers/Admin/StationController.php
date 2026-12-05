<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Station;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Station::with('category')->latest();

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $stations = $query->get();
        $categories = Category::where('is_active', true)->get();

        return view('admin.stations.index', compact('stations', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::where('is_active', true)->get();

        return view('admin.stations.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'specifications' => ['nullable', 'string'],
            'hourly_rate' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:available,maintenance'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('stations', 'public');
        }

        Station::create($validated);

        return redirect()->route('admin.stations.index')
                         ->with('success', 'Unit station berhasil ditambahkan.');
    }

    public function show(Station $station): View
    {
        $station->load(['category', 'bookings.user']);

        return view('admin.stations.show', compact('station'));
    }

    public function edit(Station $station): View
    {
        $categories = Category::all();

        return view('admin.stations.edit', compact('station', 'categories'));
    }

    public function update(Request $request, Station $station): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'specifications' => ['nullable', 'string'],
            'hourly_rate' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:available,maintenance'],
        ]);

        if ($request->hasFile('image')) {
            if ($station->image && Storage::disk('public')->exists($station->image)) {
                Storage::disk('public')->delete($station->image);
            }
            $validated['image'] = $request->file('image')->store('stations', 'public');
        }

        $station->update($validated);

        return redirect()->route('admin.stations.index')
                         ->with('success', 'Data unit station berhasil diperbarui.');
    }

    public function destroy(Station $station): RedirectResponse
    {
        if ($station->image && Storage::disk('public')->exists($station->image)) {
            Storage::disk('public')->delete($station->image);
        }

        $station->delete();

        return redirect()->route('admin.stations.index')
                         ->with('success', 'Unit station berhasil dihapus.');
    }
}