<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function index(Request $request)
    {
        $query = Alat::with('kategori');

        if ($request->has('search')) {
            $query->where('Nama_Alat', 'like', '%' . $request->search . '%');
        }

        $alat = $query->orderBy('created_at', 'desc')->paginate(10);
        return response()->json($alat);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'Kategori_Id' => 'required|exists:kategori,Kategori_Id',
            'Nama_Alat' => 'required|string',
            'Stok' => 'required|string',
            'Kondisi' => 'required|integer',
            'Status' => 'required|integer',
        ]);

        $alat = Alat::create($validated);

        return response()->json($alat, 201);
    }

    public function show($id)
    {
        $alat = Alat::with('kategori')->findOrFail($id);
        return response()->json($alat);
    }

    public function update(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);

        $validated = $request->validate([
            'Kategori_Id' => 'sometimes|required|exists:kategori,Kategori_Id',
            'Nama_Alat' => 'sometimes|required|string',
            'Stok' => 'sometimes|required|string',
            'Kondisi' => 'sometimes|required|integer',
            'Status' => 'sometimes|required|integer',
        ]);

        $alat->update($validated);

        return response()->json($alat);
    }

    public function destroy($id)
    {
        $alat = Alat::findOrFail($id);
        $nama = $alat->Nama_Alat;
        $alat->delete();

        return response()->json(null, 204);
    }
}
