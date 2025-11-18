<?php

namespace App\Http\Controllers;

use App\Models\Status;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    // show all statuses
    public function index() {
        $statuses = Status::all();
        return view('statuses.index', compact('statuses'));
    }

    // show formen create
    public function create() {
        return view('statuses.create');
    }

    // store statusa te reja
    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Status::create([
            'name' => $request->name,
            'created_by' => 1,
        ]);

        return redirect()->route('statuses.index')->with('success', 'Statusi u shtua me skuses');
    }

    // forma edit
    public function edit($id) {
        $status = Status::findOrFail($id);
        return view('statuses.edit', compact('status'));
    }

    // update
    public function update(Request $request, $id) {
        $status = Status::findOrFail($id);

        $request->validate([
            'name' =>'required|string|max:255',
        ]);

        $status->update([
            'name' => $request->name,
        ]);

        return redirect()->route('statuses.index')->with('success', 'Statusi u perditesua me sukses!');
    }

    public function destroy($id) {
        $status = Status::findOrFail($id);
        $status->delete();

        return redirect()->route('statuses.index')->with('success', 'Statusi u fshi me sukses!');
    }
}
