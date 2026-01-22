<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Playstation;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::with('playstation.type')->latest()->get();
        return view('rentals.index', compact('rentals'));
    }

    public function create()
    {
        // Mengambil unit yang tersedia beserta relasi jenisnya
        $playstations = Playstation::with('type')->where('status', 'tersedia')->get();
        return view('rentals.create', compact('playstations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'playstation_id' => 'required',
            'nama_pelanggan' => 'required',
        ]);

        // 1. Simpan data sewa
        Rental::create([
            'playstation_id' => $request->playstation_id,
            'nama_pelanggan' => $request->nama_pelanggan,
            'waktu_mulai' => now(),
            'status_pembayaran' => 'pending'
        ]);

        // 2. Ubah status PS jadi 'disewa'
        Playstation::where('id', $request->playstation_id)->update(['status' => 'disewa']);

        // 3. Kembali ke Dashboard
        return redirect()->route('dashboard')->with('success', 'Penyewaan dimulai!');
    }

   public function finish($id)
{
    $rental = Rental::with('playstation.type')->findOrFail($id);
    $waktuSelesai = now();
    $waktuMulai = \Carbon\Carbon::parse($rental->waktu_mulai);

    // 1. Hitung selisih jam dan menit secara detail
    $diff = $waktuMulai->diff($waktuSelesai);
    $durasiTeks = "";
    
    if ($diff->h > 0) {
        $durasiTeks .= $diff->h . " Jam ";
    }
    $durasiTeks .= $diff->i . " Menit";

    // 2. Hitung total menit untuk kalkulasi biaya yang adil
    $totalMenit = $waktuMulai->diffInMinutes($waktuSelesai);
    if ($totalMenit <= 0) $totalMenit = 1; // Minimal 1 menit agar tidak Rp 0

    // Rumus: (Harga Per Jam / 60 Menit) * Total Menit Pemakaian
    $hargaPerMenit = $rental->playstation->type->harga_per_jam / 60;
    $totalBayar = round($totalMenit * $hargaPerMenit);

    $rental->update([
        'waktu_selesai' => $waktuSelesai,
        'durasi_jam' => $totalMenit, // Simpan total menit ke kolom durasi_jam
        'total_bayar' => $totalBayar,
        'status_pembayaran' => 'lunas'
    ]);

    $rental->playstation->update(['status' => 'tersedia']);

    return redirect()->route('dashboard')->with('rental_invoice', [
        'pelanggan' => $rental->nama_pelanggan,
        'unit' => $rental->playstation->nama_unit,
        'durasi' => $durasiTeks,
        'total' => number_format($totalBayar, 0, ',', '.')
    ]);
}
    public function destroy($id)
    {
        $rental = Rental::findOrFail($id);

        // Jika dihapus paksa saat masih jalan, kembalikan status PS
        if (!$rental->waktu_selesai) {
            Playstation::where('id', $rental->playstation_id)->update(['status' => 'tersedia']);
        }

        $rental->delete();
        return redirect()->route('dashboard')->with('success', 'Data rental dihapus!');
    }
	
	public function edit($id)
{
    $rental = Rental::findOrFail($id);
    // Hanya rental yang belum selesai yang bisa diedit unitnya
    $playstations = Playstation::with('type')->where('status', 'tersedia')
                    ->orWhere('id', $rental->playstation_id)
                    ->get();
    
    return view('rentals.edit', compact('rental', 'playstations'));
}

public function update(Request $request, $id)
{
    $rental = Rental::findOrFail($id);
    
    // Jika unit PS diganti, update status unit lama dan baru
    if ($rental->playstation_id != $request->playstation_id) {
        Playstation::where('id', $rental->playstation_id)->update(['status' => 'tersedia']);
        Playstation::where('id', $request->playstation_id)->update(['status' => 'disewa']);
    }

    $rental->update([
        'nama_pelanggan' => $request->nama_pelanggan,
        'playstation_id' => $request->playstation_id,
    ]);

    return redirect()->route('dashboard')->with('success', 'Data rental berhasil diperbarui!');
}
public function history()
{
    $history = Rental::with('playstation.type')
                ->whereNotNull('waktu_selesai')
                ->latest()
                ->get();

    return view('rentals.history', compact('history'));
}
}