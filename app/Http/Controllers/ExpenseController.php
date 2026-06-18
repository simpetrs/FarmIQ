<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Farm;
use App\Models\Unit;
use App\Models\Activity;
use App\Models\Inventory;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        // ================= BASE QUERY =================
        $query = Expense::with(['farm', 'unit', 'activity', 'inventory', 'supplier']);

        // ================= FILTERS =================
        if ($request->filled('farm_id')) {
            $query->where('farm_id', $request->farm_id);
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $expenses = $query->latest()->paginate(10);

        // ================= CORE STATS =================
        $totalExpenses = Expense::sum('amount');

        $thisMonth = Expense::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');

        // ================= AUTO INSIGHTS =================
        $categoryStats = Expense::select('category', DB::raw('SUM(amount) as total'))
            ->groupBy('category')
            ->get();

        $farmStats = Expense::select('farm_id', DB::raw('SUM(amount) as total'))
            ->with('farm')
            ->groupBy('farm_id')
            ->get()
            ->map(function ($e) {
                return [
                    'farm' => $e->farm->name ?? 'Unknown',
                    'total' => $e->total
                ];
            });

        // ================= MONTHLY TREND =================
        $monthlyTrend = Expense::select(
                DB::raw("TO_CHAR(created_at, 'Mon') as month"),
                DB::raw('SUM(amount) as total')
            )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->get();

        // ================= AUTO CLASSIFICATION RULES =================
        foreach ($expenses as $expense) {
            if (!$expense->category) {
                $expense->category = $this->autoClassify($expense->description);
            }
        }

        $farms = Farm::all();

        return view('expenses.index', compact(
            'expenses',
            'totalExpenses',
            'thisMonth',
            'categoryStats',
            'farmStats',
            'monthlyTrend',
            'farms'
        ));
    }

    // ================= SIMPLE AI CLASSIFIER =================
    private function autoClassify($text)
    {
        $text = strtolower($text);

        if (str_contains($text, 'feed')) return 'Feed';
        if (str_contains($text, 'medicine') || str_contains($text, 'vaccine')) return 'Medical';
        if (str_contains($text, 'fuel') || str_contains($text, 'transport')) return 'Transport';
        if (str_contains($text, 'salary') || str_contains($text, 'worker')) return 'Labor';
        if (str_contains($text, 'tractor') || str_contains($text, 'machine')) return 'Equipment';

        return 'Other';
    }

    public function create()
    {
        return view('expenses.create', [
            'farms' => Farm::all(),
            'units' => Unit::all(),
            'activities' => Activity::all(),
            'inventories' => Inventory::all(),
            'suppliers' => Supplier::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'farm_id' => 'required',
            'amount' => 'required|numeric',
            'category' => 'required',
        ]);

        Expense::create($request->all());

        return redirect()->route('expenses.index')
            ->with('success', 'Expense created successfully');
    }

    public function edit($id)
    {
        return view('expenses.edit', [
            'expense' => Expense::findOrFail($id),
            'farms' => Farm::all(),
            'units' => Unit::all(),
            'activities' => Activity::all(),
            'inventories' => Inventory::all(),
            'suppliers' => Supplier::all(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $expense = Expense::findOrFail($id);
        $expense->update($request->all());

        return redirect()->route('expenses.index')
            ->with('success', 'Expense updated successfully');
    }

    public function destroy($id)
    {
        Expense::findOrFail($id)->delete();

        return redirect()->route('expenses.index')
            ->with('success', 'Expense deleted successfully');
    }
}