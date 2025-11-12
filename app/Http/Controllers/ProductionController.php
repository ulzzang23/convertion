<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Product;
use App\Models\Production;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductionController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::with(['materials' => function ($q) {
            $q->orderBy('name');
        }])->findOrFail($validated['product_id']);

        $produceQty = (int) $validated['quantity'];

        if ($product->materials->isEmpty()) {
            return back()->withErrors(['product_id' => 'Product has no material requirements.'])->withInput();
        }

        // Calculate required materials for the requested quantity
        $requirements = [];
        foreach ($product->materials as $mat) {
            // Each product unit needs pivot->quantity; multiply by produceQty
            $req = (float) $mat->pivot->quantity * $produceQty;
            $requirements[$mat->id] = [
                'model' => $mat,
                'required' => $req,
            ];
        }

        // Check stock sufficiency
        foreach ($requirements as $req) {
            if ($req['required'] > (float) $req['model']->quantity) {
                return back()->withErrors([
                    'quantity' => 'Insufficient stock for material "' . $req['model']->name . '". Required: ' . number_format($req['required'], 2) . ' ' . $req['model']->unit . ', Available: ' . number_format($req['model']->quantity, 2) . ' ' . $req['model']->unit,
                ])->withInput();
            }
        }

        // Perform production in a DB transaction
        DB::transaction(function () use ($product, $produceQty, $requirements) {
            // Create production record
            $production = Production::create([
                'product_id' => $product->id,
                'quantity' => $produceQty,
            ]);

            // Decrement materials and log usage
            $attachData = [];
            foreach ($requirements as $matId => $data) {
                /** @var Material $m */
                $m = $data['model'];
                $use = $data['required'];

                // Decrement stock
                $m->decrement('quantity', $use);

                $attachData[$matId] = ['quantity_used' => $use];
            }

            $production->materials()->sync($attachData);
        });

        return back()->with('status', 'Production recorded and stock updated.');
    }
}
