<?php

namespace App\Http\Controllers;

use App\Models\Status;
use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    // me ket metod index i bojm show krejt items
    public function index() {
        $inventories = Inventory::all();
        return view('inventory.index', compact('inventories'));
    }

    // Formen per me shtu ni send tri
    public function create() {
        $statuses = Status::all();
        return view('inventory.create', compact('statuses'));
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'type' => 'required',
            'brand' => 'nullable',
            'serial_no' => 'required|unique:inventories,serial_no',
            // 'serial_id' => 'required|exists:statuses_id',
            'serial_id' => 'exists:statuses_id',
        ]);

        Inventory::create($request->all());

        return redirect('/inventory')->with('success', 'Pajisja u shtua me sukses');
    }

    // forma per edit
    public function edit($id) {
        $inventory = Inventory::findOrFail($id);
        $statuses = Status::all();
        return view('inventory.edit', compact('inventory', 'statuses'));
    }

    // update inventory
    public function update(Request $request, $id) {
        $inventory = Inventory::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'type' => 'required',
            'brand' => 'nullable',
            'serial_no' => 'required|unique:inventories,serial_no,' . $inventory->id,
            'status_id' => 'nullable|exists:statuses,id',
        ]);

        $inventory->update($request->all());

        return redirect('/inventory')->with('success', 'Pajisja u përditësua me sukses!');
    }

    // delete inventory
    public function destroy($id) {
        $inventory = Inventory::findOrFail($id);
        $inventory->delete();

        return redirect('/inventory')->with('success', 'Pajisja u fshi me sukses!');
    }

    // pjesa invertarit
    // public function create() {

    // }
}
