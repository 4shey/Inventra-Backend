<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $query = Kategori::query();

        if ($request->has('search')) {
            $query->where('Nama_Kategori', 'like', '%' . $request->search . '%');
        }

        $kategori = $query->orderBy('created_at', 'desc')->paginate(10);
        return response()->json($kategori);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'Nama_Kategori' => 'required|string',
            'Keterangan' => 'required|string',
        ]);

        $kategori = Kategori::create($validated);

        return response()->json($kategori, 201);
    }

    public function show($id)
    {
        $kategori = Kategori::findOrFail($id);
        return response()->json($kategori);
    }

    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);
        
        $validated = $request->validate([
            'Nama_Kategori' => 'sometimes|required|string',
            'Keterangan' => 'sometimes|required|string',
        ]);

        $kategori->update($validated);

        return response()->json($kategori);
    }

    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);
        $nama = $kategori->Nama_Kategori;
        $kategori->delete();

        return response()->json(null, 204);
    }
}
