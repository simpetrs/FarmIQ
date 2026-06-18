<?php

namespace App\Http\Controllers;

use App\Models\Input;
use App\Models\Farm;
use Illuminate\Http\Request;

class InputController extends Controller
{
    public function index()
    {
        $inputs = Input::with('farm')->latest()->get();
        return view('inputs.index', compact('inputs'));
    }

    public function create()
    {
        $farms = Farm::all();
        return view('inputs.create', compact('farms'));
    }

    public function store(Request $request)
    {
        $data = $request->all();

        $data['total_cost'] = $request->quantity * $request->unit_cost;

        Input::create($data);

        return redirect()->route('inputs.index')
            ->with('success', 'Input added successfully');
    }

    public function show($id)
    {
        $input = Input::with('farm')->findOrFail($id);
        return view('inputs.show', compact('input'));
    }

    public function edit($id)
    {
        $input = Input::findOrFail($id);
        $farms = Farm::all();

        return view('inputs.edit', compact('input', 'farms'));
    }

    public function update(Request $request, $id)
    {
        $input = Input::findOrFail($id);

        $data = $request->all();
        $data['total_cost'] = $request->quantity * $request->unit_cost;

        $input->update($data);

        return redirect()->route('inputs.index')
            ->with('success', 'Input updated successfully');
    }

    public function destroy($id)
    {
        Input::findOrFail($id)->delete();

        return back()->with('success', 'Input deleted successfully');
    }
}