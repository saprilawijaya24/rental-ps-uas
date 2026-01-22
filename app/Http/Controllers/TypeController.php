<?php

namespace App\Http\Controllers; 

use Illuminate\Http\Request;
use App\Models\Type;
use App\Http\Controllers\Controller;

class TypeController extends Controller
{
    public function index()
    {
        $types = Type::all();
        return view('types.index', compact('types'));
    }

    public function create()
    {
        return view('types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jenis' => 'required',
            'harga_per_jam' => 'required|numeric',
        ]);

        Type::create($request->all());

        return redirect()->route('types.index')->with('success', 'Jenis PS berhasil ditambahkan!');
    }
	public function destroy($id)
	{
    Type::destroy($id);
    return redirect()->route('types.index')->with('success', 'Jenis PS berhasil dihapus!');
	}
	
public function edit($id)
{
    $type = Type::findOrFail($id);
    return view('types.edit', compact('type'));
}


public function update(Request $request, $id)
{
    $request->validate([
        'nama_jenis' => 'required',
        'harga_per_jam' => 'required|numeric',
    ]);

    $type = Type::findOrFail($id);
    $type->update($request->all());

    return redirect()->route('types.index')->with('success', 'Jenis PS berhasil diperbarui!');
}
}