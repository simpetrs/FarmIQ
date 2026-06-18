<?php

namespace App\Http\Controllers;

use App\Models\HealthRecord;
use App\Models\AgriEntity;
use Illuminate\Http\Request;

class HealthRecordController extends Controller
{
    public function index()
    {
        $records = HealthRecord::with('entity')->latest()->get();
        return view('health.index', compact('records'));
    }

    public function create()
    {
        $entities = AgriEntity::all();
        return view('health.create', compact('entities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'agri_entity_id' => 'required',
            'type' => 'required',
            'record_date' => 'required'
        ]);

        HealthRecord::create($request->all());

        return redirect()->route('health.index')
            ->with('success', 'Health record added');
    }

    public function edit($id)
    {
        $record = HealthRecord::findOrFail($id);
        $entities = AgriEntity::all();

        return view('health.edit', compact('record', 'entities'));
    }

    public function update(Request $request, $id)
    {
        $record = HealthRecord::findOrFail($id);
        $record->update($request->all());

        return redirect()->route('health.index')
            ->with('success', 'Updated successfully');
    }

    public function destroy($id)
    {
        HealthRecord::findOrFail($id)->delete();

        return back()->with('success', 'Deleted');
    }

    public function show($id)
    {
        $record = HealthRecord::with('entity')->findOrFail($id);
        return view('health.show', compact('record'));
    }
}