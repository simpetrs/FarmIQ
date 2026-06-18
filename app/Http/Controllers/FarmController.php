<?php

namespace App\Http\Controllers;

use App\Models\Farm;
use Illuminate\Http\Request;

class FarmController extends Controller
{
    /**
     * BASE QUERY (IMPORTANT FOR MULTI-TENANT)
     */
    private function baseQuery()
    {
        $query = Farm::query();

        // 🟢 ADMIN SEES ALL
        if (!auth()->user()->isAdmin()) {
            $query->where('user_id', auth()->id());
        }

        return $query;
    }

    /**
     * INDEX
     */
    public function index(Request $request)
    {
        $query = $this->baseQuery();

        // SEARCH
        if ($request->filled('search')) {

            $search = strtolower($request->search);

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(type) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(location) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(status) LIKE ?', ["%{$search}%"]);
            });
        }

        // FILTER
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $farms = $query->latest()->paginate(10);

        // COUNTERS (SAFE)
        $base = $this->baseQuery();

        $totalFarms = (clone $base)->count();
        $activeFarms = (clone $base)->where('status', 'Active')->count();
        $inactiveFarms = (clone $base)->where('status', 'Closed')->count();

        return view('farms.index', compact(
            'farms',
            'totalFarms',
            'activeFarms',
            'inactiveFarms'
        ));
    }

    /**
     * CREATE
     */
    public function create()
    {
        return view('farms.create');
    }

    /**
     * STORE
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Farm::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'location' => $request->location,
            'type' => $request->type,
            'size' => $request->size,
            'unit_measure' => $request->unit_measure,
            'description' => $request->description,
            'status' => 'Active',
        ]);

        return redirect('/farms')->with('success', 'Farm created successfully');
    }

    /**
     * SHOW
     */
    public function show($id)
    {
        $farm = $this->baseQuery()->findOrFail($id);

        $totalUnits = $farm->units()->count();
        $activeUnits = $farm->units()->where('status', 'Active')->count();
        $closedUnits = $farm->units()->where('status', 'Closed')->count();

        $recentUnits = $farm->units()
            ->latest()
            ->take(5)
            ->get();

        return view('farms.show', compact(
            'farm',
            'totalUnits',
            'activeUnits',
            'closedUnits',
            'recentUnits'
        ));
    }

    /**
     * EDIT
     */
    public function edit(Farm $farm)
    {
        abort_unless(auth()->user()->isAdmin() || $farm->user_id === auth()->id(), 403);

        return view('farms.edit', compact('farm'));
    }

    /**
     * UPDATE
     */
    public function update(Request $request, Farm $farm)
    {
        abort_unless(auth()->user()->isAdmin() || $farm->user_id === auth()->id(), 403);

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $farm->update([
            'name' => $request->name,
            'type' => $request->type,
            'location' => $request->location,
            'size' => $request->size,
            'unit_measure' => $request->unit_measure,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect('/farms')->with('success', 'Farm updated successfully');
    }

    /**
     * DELETE
     */
    public function destroy(Farm $farm)
    {
        abort_unless(auth()->user()->isAdmin() || $farm->user_id === auth()->id(), 403);

        $farm->delete();

        return redirect('/farms')->with('success', 'Farm deleted successfully');
    }

    /**
     * TOGGLE STATUS
     */
    public function toggleStatus(Farm $farm)
    {
        abort_unless(auth()->user()->isAdmin() || $farm->user_id === auth()->id(), 403);

        $farm->status = $farm->status === 'Active' ? 'Closed' : 'Active';
        $farm->save();

        return back()->with('success', 'Farm status updated');
    }

    /**
     * EXPORT CSV
     */
    public function export()
    {
        $farms = $this->baseQuery()->get();

        $filename = "farms_" . now()->format('Y-m-d_His') . ".csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
        ];

        $callback = function () use ($farms) {

            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Name',
                'Type',
                'Location',
                'Size',
                'Unit',
                'Status',
            ]);

            foreach ($farms as $farm) {
                fputcsv($handle, [
                    $farm->name,
                    $farm->type,
                    $farm->location,
                    $farm->size,
                    $farm->unit_measure,
                    $farm->status,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}