<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use App\Models\Farm;
use App\Models\Supplier;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    /**
     * LIST UNITS
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $search = trim($request->search);

        $query = Unit::with('farm');

        if (!$user->isAdmin()) {
            $query->whereHas('farm', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($search) . '%'])
                    ->orWhereRaw('LOWER(type) LIKE ?', ['%' . strtolower($search) . '%'])
                    ->orWhereRaw('LOWER(category) LIKE ?', ['%' . strtolower($search) . '%'])
                    ->orWhereRaw('LOWER(location) LIKE ?', ['%' . strtolower($search) . '%'])
                    ->orWhereRaw('LOWER(manager) LIKE ?', ['%' . strtolower($search) . '%'])
                    ->orWhereRaw('LOWER(unit_measure) LIKE ?', ['%' . strtolower($search) . '%'])
                    ->orWhereRaw('LOWER(status) LIKE ?', ['%' . strtolower($search) . '%'])
                    ->orWhereHas('farm', function ($f) use ($search) {
                        $f->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($search) . '%']);
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $units = $query->latest()->paginate(10);

        $baseQuery = Unit::query();

        if (!$user->isAdmin()) {
            $baseQuery->whereHas('farm', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        $totalUnits = (clone $baseQuery)->count();
        $activeUnits = (clone $baseQuery)->where('status', 'Active')->count();
        $closedUnits = (clone $baseQuery)->where('status', 'Closed')->count();

        return view('units.index', compact(
            'units',
            'totalUnits',
            'activeUnits',
            'closedUnits'
        ));
    }

    /**
     * CREATE (FIXED HERE 🔥)
     */
    public function create()
    {
        $user = auth()->user();

        return view('units.create', [
            'farms' => $user->isAdmin()
                ? Farm::all()
                : Farm::where('user_id', $user->id)->get(),

            // ✅ FIX: THIS WAS MISSING (caused your error)
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    /**
     * STORE
     */
    public function store(Request $request)
    {
        $request->validate([
            'farm_id' => 'required|exists:farms,id',
            'name' => 'required|string|max:255',
            'type' => 'required|string',
        ]);

        $farm = Farm::findOrFail($request->farm_id);

        if (!auth()->user()->isAdmin() && $farm->user_id !== auth()->id()) {
            abort(403);
        }

        Unit::create([
            'farm_id' => $request->farm_id,
            'name' => $request->name,
            'type' => $request->type,
            'category' => $request->category,
            'location' => $request->location,
            'manager' => $request->manager,
            'size' => $request->size,
            'unit_measure' => $request->unit_measure,
            'quantity' => $request->quantity,
            'start_date' => $request->start_date,
            'expected_end_date' => $request->expected_end_date,
            'budget' => $request->budget,
            'notes' => $request->notes,
            'status' => 'Active',
        ]);

        return redirect('/units')->with('success', 'Unit created successfully');
    }

    /**
     * SHOW
     */
    public function show(Unit $unit)
    {
        $this->authorizeUnit($unit);
        return view('units.show', compact('unit'));
    }

    /**
     * EDIT
     */
    public function edit(Unit $unit)
    {
        $this->authorizeUnit($unit);

        return view('units.edit', [
            'unit' => $unit,
            'farms' => auth()->user()->isAdmin()
                ? Farm::all()
                : Farm::where('user_id', auth()->id())->get()
        ]);
    }

    /**
     * UPDATE
     */
    public function update(Request $request, Unit $unit)
    {
        $this->authorizeUnit($unit);

        $request->validate([
            'farm_id' => 'required|exists:farms,id',
            'name' => 'required|string|max:255',
            'type' => 'required|string',
        ]);

        $unit->update($request->all());

        return redirect('/units')->with('success', 'Unit updated successfully');
    }

    /**
     * DELETE
     */
    public function destroy(Unit $unit)
    {
        $this->authorizeUnit($unit);
        $unit->delete();

        return redirect('/units')->with('success', 'Unit deleted successfully');
    }

    /**
     * TOGGLE STATUS
     */
    public function toggleStatus(Unit $unit)
    {
        $this->authorizeUnit($unit);

        $unit->status = $unit->status === 'Active' ? 'Closed' : 'Active';
        $unit->save();

        return redirect('/units')->with('success', 'Status updated');
    }

    /**
     * EXPORT
     */
    public function export()
    {
        $user = auth()->user();

        $units = Unit::with('farm');

        if (!$user->isAdmin()) {
            $units->whereHas('farm', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        $units = $units->get();

        $filename = "units_export_" . date('Y-m-d_H-i-s') . ".csv";

        $handle = fopen($filename, 'w+');

        fputcsv($handle, [
            'Farm', 'Name', 'Type', 'Category',
            'Location', 'Manager', 'Quantity',
            'Size', 'Budget', 'Status', 'Start Date'
        ]);

        foreach ($units as $unit) {
            fputcsv($handle, [
                $unit->farm->name ?? '',
                $unit->name,
                $unit->type,
                $unit->category,
                $unit->location,
                $unit->manager,
                $unit->quantity,
                $unit->size . ' ' . $unit->unit_measure,
                $unit->budget,
                $unit->status,
                $unit->start_date,
            ]);
        }

        fclose($handle);

        return response()->download($filename)->deleteFileAfterSend(true);
    }

    /**
     * AUTH CHECK
     */
    private function authorizeUnit(Unit $unit)
    {
        if (auth()->user()->isAdmin()) {
            return true;
        }

        abort_unless($unit->farm->user_id === auth()->id(), 403);
    }
}