<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Farm;
use App\Models\Unit;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    /**
     * INDEX
     */
    public function index(Request $request)
    {
        $query = Activity::with(['farm', 'unit'])
            ->whereHas('farm', function ($q) {
                $q->where('user_id', auth()->id());
            });

        // SEARCH
        if ($request->filled('search')) {
            $search = strtolower(trim($request->search));

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(type) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(status) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(category) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(description) LIKE ?', ["%{$search}%"])
                  ->orWhereHas('farm', fn($f) =>
                        $f->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
                  )
                  ->orWhereHas('unit', fn($u) =>
                        $u->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
                  );
            });
        }

        // FILTER
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $activities = $query->latest()->paginate(10);

        $base = Activity::whereHas('farm', function ($q) {
            $q->where('user_id', auth()->id());
        });

        return view('activities.index', [
            'activities' => $activities,
            'total' => (clone $base)->count(),
            'planned' => (clone $base)->where('status', 'planned')->count(),
            'inProgress' => (clone $base)->where('status', 'in_progress')->count(),
            'completed' => (clone $base)->where('status', 'completed')->count(),
        ]);
    }

    /**
     * CREATE
     */
    public function create()
    {
        return view('activities.create', [
            'farms' => Farm::where('user_id', auth()->id())->get(),
            'units' => Unit::whereHas('farm', function ($q) {
                $q->where('user_id', auth()->id());
            })->get()
        ]);
    }

    /**
     * STORE
     */
    public function store(Request $request)
    {
        $request->validate([
            'farm_id' => 'required|exists:farms,id',
            'unit_id' => 'required|exists:units,id',
            'type' => 'required|string|max:255',
            'activity_date' => 'required|date',
        ]);

        Activity::create([
            'farm_id' => $request->farm_id,
            'unit_id' => $request->unit_id,
            'type' => $request->type,
            'category' => $request->category,
            'description' => $request->description,
            'quantity' => $request->quantity,
            'unit_of_measure' => $request->unit_of_measure,
            'cost' => $request->cost,
            'activity_date' => $request->activity_date,
            'status' => 'planned',
            'user_id' => auth()->id(),
            'reference_code' => 'ACT-' . rand(1000, 9999),
        ]);

        return redirect('/activities')->with('success', 'Activity created successfully');
    }

    /**
     * SHOW
     */
    public function show(Activity $activity)
    {
        abort_unless(optional($activity->farm)->user_id === auth()->id(), 403);

        return view('activities.show', compact('activity'));
    }

    /**
     * EDIT
     */
    public function edit(Activity $activity)
    {
        abort_unless(optional($activity->farm)->user_id === auth()->id(), 403);

        return view('activities.edit', [
            'activity' => $activity,
            'farms' => Farm::where('user_id', auth()->id())->get(),
            'units' => Unit::whereHas('farm', fn($q) =>
                $q->where('user_id', auth()->id())
            )->get(),
        ]);
    }

    /**
     * UPDATE (FIXED - NO request->all())
     */
    public function update(Request $request, Activity $activity)
    {
        abort_unless(optional($activity->farm)->user_id === auth()->id(), 403);

        $request->validate([
            'type' => 'required|string|max:255',
            'activity_date' => 'required|date',
        ]);

        $activity->update([
            'farm_id' => $request->farm_id,
            'unit_id' => $request->unit_id,
            'type' => $request->type,
            'category' => $request->category,
            'description' => $request->description,
            'quantity' => $request->quantity,
            'unit_of_measure' => $request->unit_of_measure,
            'cost' => $request->cost,
            'activity_date' => $request->activity_date,
            'status' => $request->status,
        ]);

        return redirect('/activities')->with('success', 'Activity updated successfully');
    }

    /**
     * DELETE
     */
    public function destroy(Activity $activity)
    {
        abort_unless(optional($activity->farm)->user_id === auth()->id(), 403);

        $activity->delete();

        return redirect('/activities')->with('success', 'Activity deleted successfully');
    }

    /**
     * TOGGLE STATUS
     */
    public function toggleStatus(Activity $activity)
    {
        abort_unless(optional($activity->farm)->user_id === auth()->id(), 403);

        $activity->status = match ($activity->status) {
            'planned' => 'in_progress',
            'in_progress' => 'completed',
            default => 'planned',
        };

        $activity->save();

        return back()->with('success', 'Status updated');
    }

    /**
     * CALENDAR EVENTS
     */
    public function calendarEvents()
    {
        $activities = Activity::with(['farm', 'unit'])
            ->whereHas('farm', function ($q) {
                $q->where('user_id', auth()->id());
            })
            ->get();

        return response()->json(
            $activities->map(fn($a) => [
                'id' => $a->id,
                'title' => $a->type . ' - ' . ($a->unit->name ?? ''),
                'start' => $a->activity_date,
                'color' => match ($a->status) {
                    'completed' => '#16a34a',
                    'in_progress' => '#f59e0b',
                    default => '#3b82f6',
                }
            ])
        );
    }

    /**
     * EXPORT
     */
    public function export()
    {
        $activities = Activity::with(['farm', 'unit'])
            ->whereHas('farm', fn($q) =>
                $q->where('user_id', auth()->id())
            )->get();

        $filename = 'activities_' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($activities) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Farm','Unit','Type','Category','Status','Quantity','Unit','Cost','Date'
            ]);

            foreach ($activities as $a) {
                fputcsv($file, [
                    $a->farm->name ?? '',
                    $a->unit->name ?? '',
                    $a->type,
                    $a->category,
                    $a->status,
                    $a->quantity,
                    $a->unit_of_measure,
                    $a->cost,
                    $a->activity_date,
                ]);
            }

            fclose($file);
        }, $filename);
    }
}