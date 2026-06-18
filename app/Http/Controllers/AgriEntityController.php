<?php

namespace App\Http\Controllers;

use App\Models\AgriEntity;
use App\Models\Farm;
use Illuminate\Http\Request;

class AgriEntityController extends Controller
{
    public function index()
    {
        $entities = AgriEntity::with('farm')->latest()->get();
        return view('entities.index', compact('entities'));
    }

    public function create()
    {
        $farms = Farm::all();
        return view('entities.create', compact('farms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'farm_id' => 'required|exists:farms,id',
            'type' => 'required|in:animal,bird,plant',
            'name' => 'required'
        ]);

        AgriEntity::create($request->all());

        return redirect()->route('entities.index')
            ->with('success', 'Entity created successfully');
    }

    public function edit($id)
    {
        $entity = AgriEntity::findOrFail($id);
        $farms = Farm::all();

        return view('entities.edit', compact('entity', 'farms'));
    }

    public function update(Request $request, $id)
    {
        $entity = AgriEntity::findOrFail($id);
        $entity->update($request->all());

        return redirect()->route('entities.index')
            ->with('success', 'Entity updated successfully');
    }

    public function destroy($id)
    {
        AgriEntity::findOrFail($id)->delete();

        return back()->with('success', 'Entity deleted');
    }
    
    public function show($id)
    {
        $entity = AgriEntity::with('farm', 'healthRecords')->findOrFail($id);
        return view('entities.show', compact('entity'));
    }
}