<?php

namespace App\Http\Controllers;

use App\Models\Playstation;
use App\Models\Type; // Import Model Type
use Illuminate\Http\Request;

class PlaystationController extends Controller
{
    public function index()
    {
        // Eager Loading 'type' agar tidak berat saat load data relasi
        $playstations = Playstation::with('type')->get();
        return view('playstations.index', compact('playstations'));
    }

    public function create()
{
    $types = \App\Models\Type::all();    
    return view('playstations.create', compact('types'));
}

   public function store(Request $request)
{
    $request->validate([
        'type_id'   => 'required|exists:types,id',
        'nama_unit' => 'required|string|max:255',
    ]);

    \App\Models\Playstation::create([
    'type_id'    => $request->type_id,
    'nama_unit'  => $request->nama_unit,
    'nomor_seri' => $request->deskripsi ?? ('PS-' . time()), // Gunakan deskripsi jika diisi, jika tidak gunakan kode otomatis
    'status'     => $request->status,
]);

    return redirect()->route('playstations.index')->with('success', 'Unit PS berhasil ditambah!');
}
	public function destroy($id)
	{
		Playstation::destroy($id);
		return redirect()->route('playstations.index')->with('success', 'Unit PS berhasil dihapus!');
	}
public function edit($id)
{
    $ps = Playstation::findOrFail($id);
    $types = Type::all(); // Kita butuh ini untuk dropdown pilihan jenis
    return view('playstations.edit', compact('ps', 'types'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'type_id' => 'required',
        'nama_unit' => 'required',
        'nomor_seri' => 'required|unique:playstations,nomor_seri,' . $id,
    ]);

    $ps = Playstation::findOrFail($id);
    $ps->update($request->all());

    return redirect()->route('playstations.index')->with('success', 'Data Unit PS berhasil diperbarui!');
}
}