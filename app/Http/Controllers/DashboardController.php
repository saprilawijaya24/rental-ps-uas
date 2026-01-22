<?php

namespace App\Http\Controllers;

use App\Models\Type;
use App\Models\Playstation;
use App\Models\Rental;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
public function index()
{
    $data = [
        'unit_tersedia'  => \App\Models\Playstation::where('status', 'tersedia')->count(),
        'sewa_aktif'     => \App\Models\Rental::whereNull('waktu_selesai')->count(),
        'total_pendapatan' => \App\Models\Rental::sum('total_bayar'),
        
        // Ambil rental yang sedang berjalan untuk ditampilkan di tabel dashboard
        'active_rentals' => \App\Models\Rental::with('playstation.type')
                            ->whereNull('waktu_selesai') 
                            ->latest()
                            ->get()
    ];

    return view('dashboard', compact('data'));
}
	
}