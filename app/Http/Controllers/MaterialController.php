<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function index(Request $request): View
    {
        $materials = Material::orderBy('created_at', 'desc')->get();
        $products = Product::with([
            'materials' => function ($q) {
                $q->orderBy('name');
            }
        ])->orderBy('created_at', 'desc')->get();
        return view('materials.index', compact('materials', 'products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'unit' => ['required', 'string', 'max:50'],
        ]);

        Material::create($validated);

        return redirect()->back()->with('status', 'Material added');
    }

    public function update(Request $request, Material $material): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'unit' => ['required', 'string', 'max:50'],
        ]);

        $material->update($validated);

        return redirect()->back()->with('status', 'Material updated');
    }

    public function destroy(Material $material): RedirectResponse
    {
        // Check if material is used in any products
        if ($material->products()->exists()) {
            return redirect()->back()->withErrors(['error' => 'Cannot delete material that is attached to products. Please detach it from all products first.']);
        }

        $material->delete();

        return redirect()->back()->with('status', 'Material deleted');
    }
}
