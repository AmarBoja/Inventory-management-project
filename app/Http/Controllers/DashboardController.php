<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\Inventory;
use App\Models\Status;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    public function index() {
        if (!session('admin_id')) {
        return redirect('/login')->with('error', 'Ju duhet të kyçeni fillimisht!');
    }
        $totalStaff = Staff::count();
        $totalInv = Inventory::count();
        $defektStatus = Status::where('name', 'Me defekt')->first();

        $defectiveCount = $defektStatus
        ? Inventory::where('status_id', $defektStatus->id)->count()
        : 0;

        return view('dashboard', compact('totalStaff', 'totalInv', 'defectiveCount'));

        // return view('dashboard', compact('totalInv'));
        
    }
}
