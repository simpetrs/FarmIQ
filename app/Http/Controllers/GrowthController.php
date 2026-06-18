<?php

namespace App\Http\Controllers;

use App\Models\Growth;
use App\Models\AgriEntity;
use Illuminate\Http\Request;

class GrowthController extends Controller
{
    public function index()
    {
        $growths = Growth::with(['agriEntity.farm'])
            ->latest()
            ->paginate(10);

        // FULL dataset for analytics
        $all = Growth::with(['agriEntity.farm'])->get();

        return view('growth.index', compact('growths', 'all'));
    }

    public function create()
    {
        return view('growth.create', [
            'entities' => AgriEntity::with('farm')->get()
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'agri_entity_id' => 'required|exists:agri_entities,id',
            'metric' => 'required|string|max:100',
            'value' => 'required|numeric',
            'unit' => 'nullable|string|max:20',
            'growth_stage' => 'nullable|string|max:50',
            'day_of_cycle' => 'nullable|integer',
            'temperature' => 'nullable|numeric',
            'humidity' => 'nullable|numeric',
            'notes' => 'nullable|string',
            'record_date' => 'required|date',
        ]);

        Growth::create($data);

        return redirect()->route('growth.index')
            ->with('success', 'Growth record saved successfully');
    }

    public function show($id)
    {
        return view('growth.show', [
            'growth' => Growth::with(['agriEntity.farm'])->findOrFail($id)
        ]);
    }

    public function edit($id)
    {
        return view('growth.edit', [
            'growth' => Growth::findOrFail($id),
            'entities' => AgriEntity::with('farm')->get()
        ]);
    }

    public function update(Request $request, $id)
    {
        $growth = Growth::findOrFail($id);
        $growth->update($request->all());

        return redirect()->route('growth.index')
            ->with('success', 'Growth updated successfully');
    }

    public function destroy($id)
    {
        Growth::findOrFail($id)->delete();

        return back()->with('success', 'Growth deleted successfully');
    }
}