<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index() {
        if (!session('admin_id')) {
            return redirect('/login')->with('error', 'Ju duhet të kyçeni fillimisht!');
        }
        // get krejt stafin prej databazes
        $stafi = Staff::all();

        $stafi = Staff::with(['assignments.inventory'])->get();

        return view('staff.index', compact('stafi'));
    }

    public function create() {
        return view('staff.create');
    }

    public function store(Request $request) {
        $validateData = $request->validate([
            'emri' => ['required', 'string', 'max:255'],
            'mbiemri' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:staff'],
            'pozita' => 'required',
        ]);

        $stafi = Staff::create($validateData);

        return redirect('/staff')->with('success', 'Stafi u shtua me sukses!');
    }

    public function edit($id) {
        $person = Staff::with('assignments.inventory')->findOrFail($id);
        return view('staff.edit', compact('person'));
    }

    public function update(Request $request, $id) {
        $person = Staff::findOrFail($id);

        $validateData = $request->validate([
            'emri' => 'required|string|max:255',
            'mbiemri' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:staff,email,' . $person->id,
            'pozita' => 'required',
        ]);

        $person->update($validateData);

        return redirect('/staff')->with('success', 'Stafi u perditesua me sukes');
    }

    public function destroy($id) {
        $person = Staff::findOrFail($id);
        $person->delete();

        return redirect('/staff')->with('success', 'Stafi u fshi me sukses');
    }
}
