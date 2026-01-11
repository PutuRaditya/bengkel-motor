<?php

namespace App\Http\Controllers;

use App\Models\Part;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $parts = Part::orderBy('name')->paginate(30);
        return view('inventory.index', compact('parts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku' => 'nullable|string|unique:parts|max:50',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'supplier' => 'nullable|string|max:100',
            'reorder_level' => 'nullable|integer|min:0',
        ]);

        Part::create($validated);
        return redirect()->route('inventory.index')->with('success', 'Part berhasil ditambahkan.');
    }

    public function update(Request $request, Part $inventory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'supplier' => 'nullable|string|max:100',
            'reorder_level' => 'nullable|integer|min:0',
        ]);

        $inventory->update($validated);
        return redirect()->route('inventory.index')->with('success', 'Part berhasil diperbarui.');
    }

    public function destroy(Part $inventory)
    {
        $inventory->delete();
        return redirect()->route('inventory.index')->with('success', 'Part berhasil dihapus.');
    }
}
