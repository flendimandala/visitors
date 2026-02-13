<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Visit::with('visitor');

        // Filter berdasarkan Nama atau NIK
        if ($request->has('search')) {
            $query->whereHas('visitor', function($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('nik', 'like', '%' . $request->search . '%');
            });
        }

        // Filter berdasarkan Tanggal
        if ($request->filled('date')) {
            $query->whereDate('check_in', $request->date);
        }

        $visits = $query->orderBy('check_in', 'desc')->paginate(10);

        return view('management.history', compact('visits'));
    }
}