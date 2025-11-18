<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Staff;
use App\Models\Inventory;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index()
    {
        $assignments = Assignment::with(['staff', 'inventory'])->get();
        return view('assignments.index', compact('assignments'));
    }

    public function create(Request $request)
    {
        $staff = Staff::all();
        $inventories = Inventory::all();
        $selectedInventoryId = $request->inventory_id;

        return view('assignments.create', compact('staff', 'inventories', 'selectedInventoryId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'staff_id' => 'required|exists:staff,id',
            'inventory_id' => 'required|exists:inventories,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $inventory = Inventory::findOrFail($request->inventory_id);

        if($inventory->availableCount() <= 0) {
            return back()->with('Error', 'Nuk ka me pajisje te lira nga ky lloj!');
        }

        Assignment::create($request->all());

        return redirect()->route('assignments.index')->with('success', 'Pajisja iu caktua stafit me sukses!');
    }

    public function edit($id)
    {
        $assignment = Assignment::with(['staff', 'inventory'])->findOrFail($id);
        return view('assignments.edit', compact('assignment'));
    }

    public function update(Request $request, $id)
    {
        $assignment = Assignment::findOrFail($id);

        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $assignment->update($request->all());

        return redirect()->route('assignments.index')->with('success', 'Historiku u përditësua me sukses!');
    }

    public function destroy($id)
    {
        $assignment = Assignment::findOrFail($id);
        $assignment->delete();

        return redirect()->route('assignments.index')->with('success', 'Historiku u fshi me sukses!');
    }
}
