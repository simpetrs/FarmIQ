<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Supplier;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    // =========================
    // INDEX
    // =========================
    public function index()
    {
        $inventories = Inventory::with('supplier')
            ->latest()
            ->paginate(10);

        $lowStock = Inventory::whereColumn('quantity', '<=', 'minimum_stock')->count();
        $outOfStock = Inventory::where('quantity', 0)->count();

        $totalValue = Inventory::selectRaw('COALESCE(SUM(quantity * unit_price),0) as value')
            ->value('value');

        return view('inventory.index', compact(
            'inventories',
            'lowStock',
            'outOfStock',
            'totalValue'
        ));
    }

    // =========================
    // CREATE FORM
    // =========================
    public function create()
    {
        $suppliers = Supplier::where('status', 'active')->get();

        return view('inventory.create', compact('suppliers'));
    }

    // =========================
    // STORE
    // =========================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'unit' => 'nullable|string|max:50',
            'unit_price' => 'required|numeric|min:0',
            'minimum_stock' => 'nullable|integer|min:0',
            'expiry_date' => 'nullable|date',
            'description' => 'nullable|string',
            'supplier_id' => 'required|exists:suppliers,id',
        ]);

        Inventory::create([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'quantity' => $validated['quantity'],
            'unit' => $validated['unit'] ?? null,
            'unit_price' => $validated['unit_price'],
            'minimum_stock' => $validated['minimum_stock'] ?? 10,
            'expiry_date' => $validated['expiry_date'] ?? null,
            'description' => $validated['description'] ?? null,
            'supplier_id' => $validated['supplier_id'],
            'status' => 'active',
        ]);

        return redirect()->route('inventory.index')
            ->with('success', 'Inventory item created successfully');
    }

    // =========================
    // SHOW
    // =========================
    public function show($id)
    {
        $inventory = Inventory::with('supplier')->findOrFail($id);

        return view('inventory.show', compact('inventory'));
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        $inventory = Inventory::with('supplier')->findOrFail($id);
        $suppliers = Supplier::where('status', 'active')->get();

        return view('inventory.edit', compact('inventory', 'suppliers'));
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $inventory = Inventory::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'unit' => 'nullable|string|max:50',
            'unit_price' => 'required|numeric|min:0',
            'minimum_stock' => 'nullable|integer|min:0',
            'expiry_date' => 'nullable|date',
            'description' => 'nullable|string',
            'supplier_id' => 'required|exists:suppliers,id',
        ]);

        $inventory->update([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'quantity' => $validated['quantity'],
            'unit' => $validated['unit'] ?? null,
            'unit_price' => $validated['unit_price'],
            'minimum_stock' => $validated['minimum_stock'] ?? 10,
            'expiry_date' => $validated['expiry_date'] ?? null,
            'description' => $validated['description'] ?? null,
            'supplier_id' => $validated['supplier_id'],
        ]);

        return redirect()->route('inventory.index')
            ->with('success', 'Inventory item updated successfully');
    }

    // =========================
    // DELETE
    // =========================
    public function destroy($id)
    {
        Inventory::destroy($id);

        return redirect()->route('inventory.index')
            ->with('success', 'Item deleted successfully');
    }
}