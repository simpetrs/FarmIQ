<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Customer;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    /**
     * Display Sales Dashboard
     */
    public function index()
    {
        $sales = Sale::with('customer')
            ->latest()
            ->paginate(10);

        $totalSales = Sale::count();

        $totalRevenue = Sale::sum('total_amount');

        $paidRevenue = Sale::where('payment_status', 'Paid')
            ->sum('total_amount');

        $pendingRevenue = Sale::where('payment_status', 'Pending')
            ->sum('total_amount');

        $cancelledRevenue = Sale::where('payment_status', 'Cancelled')
            ->sum('total_amount');

        return view('sales.index', compact(
            'sales',
            'totalSales',
            'totalRevenue',
            'paidRevenue',
            'pendingRevenue',
            'cancelledRevenue'
        ));
    }

    /**
     * Show Create Form
     */
    public function create()
    {
        $customers = Customer::orderBy('name')->get();

        return view('sales.create', compact('customers'));
    }

    /**
     * Store New Sale
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id'    => 'required|exists:customers,id',
            'product_name'   => 'required|string|max:255',
            'quantity'       => 'required|integer|min:1',
            'unit_price'     => 'required|numeric|min:0',
            'sale_date'      => 'nullable|date',
            'payment_status' => 'nullable'
        ]);

        Sale::create([
            'customer_id'    => $request->customer_id,
            'product_name'   => $request->product_name,
            'quantity'       => $request->quantity,
            'unit_price'     => $request->unit_price,
            'total_amount'   => $request->quantity * $request->unit_price,
            'sale_date'      => $request->sale_date ?? now(),
            'payment_status' => $request->payment_status ?? 'Pending',
            'notes'          => $request->notes,
        ]);

        return redirect()
            ->route('sales.index')
            ->with('success', 'Sale recorded successfully.');
    }

    /**
     * View Sale Details
     */
    public function show($id)
    {
        $sale = Sale::with('customer')->findOrFail($id);

        return view('sales.show', compact('sale'));
    }

    /**
     * Edit Form
     */
    public function edit($id)
    {
        $sale = Sale::findOrFail($id);

        $customers = Customer::orderBy('name')->get();

        return view('sales.edit', compact(
            'sale',
            'customers'
        ));
    }

    /**
     * Update Sale
     */
    public function update(Request $request, $id)
    {
        $sale = Sale::findOrFail($id);

        $request->validate([
            'customer_id'    => 'required|exists:customers,id',
            'product_name'   => 'required|string|max:255',
            'quantity'       => 'required|integer|min:1',
            'unit_price'     => 'required|numeric|min:0',
            'sale_date'      => 'required|date',
            'payment_status' => 'required'
        ]);

        $sale->update([
            'customer_id'    => $request->customer_id,
            'product_name'   => $request->product_name,
            'quantity'       => $request->quantity,
            'unit_price'     => $request->unit_price,
            'total_amount'   => $request->quantity * $request->unit_price,
            'sale_date'      => $request->sale_date,
            'payment_status' => $request->payment_status,
            'notes'          => $request->notes,
        ]);

        return redirect()
            ->route('sales.index')
            ->with('success', 'Sale updated successfully.');
    }

    /**
     * Delete Sale
     */
    public function destroy($id)
    {
        $sale = Sale::findOrFail($id);

        $sale->delete();

        return redirect()
            ->route('sales.index')
            ->with('success', 'Sale deleted successfully.');
    }
}