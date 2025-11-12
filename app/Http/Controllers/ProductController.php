<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with([
            'materials' => function ($q) {
                $q->orderBy('name');
            }
        ])->orderBy('created_at', 'desc')->get();
        $materials = Material::orderBy('name')->get();
        return view('products.index', compact('products', 'materials'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        Product::create($validated);

        return redirect()->back()->with('status', 'Product created');
    }

    public function attachMaterial(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'material_id' => ['required', 'exists:materials,id'],
            'quantity' => ['required', 'numeric', 'min:0'],
        ]);

        $material = Material::findOrFail($validated['material_id']);

        // Check if material has sufficient stock
        if ($material->quantity < $validated['quantity']) {
            return redirect()->back()->withErrors([
                'quantity' => 'Insufficient stock. Available: ' . number_format($material->quantity, 2) . ' ' . $material->unit . ', Required: ' . number_format($validated['quantity'], 2) . ' ' . $material->unit,
            ])->withInput();
        }

        // Reduce material stock
        $material->decrement('quantity', $validated['quantity']);

        // Upsert pivot: if exists, update quantity; else attach
        $product->materials()->syncWithoutDetaching([
            $validated['material_id'] => ['quantity' => $validated['quantity']],
        ]);

        return redirect()->back()->with('status', 'Material attached to product and stock reduced');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $product->update($validated);

        return redirect()->back()->with('status', 'Product updated');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->back()->with('status', 'Product deleted');
    }
}
