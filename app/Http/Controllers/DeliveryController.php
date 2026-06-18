<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Farm;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\Inventory;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DeliveryController extends Controller
{
    public function index()
    {
        $deliveries = Delivery::with([
            'farm',
            'customer',
            'sale',
            'inventory',
            'unit'
        ])
        ->latest()
        ->paginate(10);

        $all = Delivery::with([
            'farm',
            'customer',
            'sale'
        ])->get();

        return view('deliveries.index', compact('deliveries', 'all'));
    }

    public function create()
    {
        return view('deliveries.create', [
            'farms' => Farm::all(),
            'customers' => Customer::all(),
            'sales' => Sale::all(),
            'inventories' => Inventory::all(),
            'units' => Unit::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'farm_id' => 'required|exists:farms,id',
            'customer_id' => 'required|exists:customers,id',
            'sale_id' => 'nullable|exists:sales,id',
            'inventory_id' => 'nullable|exists:inventories,id',
            'unit_id' => 'nullable|exists:units,id',
            'delivery_date' => 'required|date',
            'status' => 'required|string',
            'destination' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $data['delivery_code'] = 'DLV-' . strtoupper(Str::random(8));

        Delivery::create($data);

        return redirect()->route('deliveries.index')
            ->with('success', 'Delivery created successfully');
    }

    public function show($id)
    {
        $delivery = Delivery::with([
            'farm',
            'customer',
            'sale',
            'inventory',
            'unit'
        ])->findOrFail($id);

        return view('deliveries.show', compact('delivery'));
    }

    public function edit($id)
    {
        return view('deliveries.edit', [
            'delivery' => Delivery::findOrFail($id),
            'farms' => Farm::all(),
            'customers' => Customer::all(),
            'sales' => Sale::all(),
            'inventories' => Inventory::all(),
            'units' => Unit::all(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $delivery = Delivery::findOrFail($id);

        $data = $request->validate([
            'farm_id' => 'required|exists:farms,id',
            'customer_id' => 'required|exists:customers,id',
            'sale_id' => 'nullable|exists:sales,id',
            'inventory_id' => 'nullable|exists:inventories,id',
            'unit_id' => 'nullable|exists:units,id',
            'delivery_date' => 'required|date',
            'status' => 'required|string',
            'destination' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $delivery->update($data);

        return redirect()->route('deliveries.index')
            ->with('success', 'Delivery updated successfully');
    }

    public function destroy($id)
    {
        Delivery::findOrFail($id)->delete();

        return back()->with('success', 'Delivery deleted successfully');
    }
}