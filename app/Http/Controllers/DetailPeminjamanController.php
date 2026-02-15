<?php

namespace App\Http\Controllers;

use App\Models\DetailPeminjaman;
use Illuminate\Http\Request;

class DetailPeminjamanController extends Controller
{
    public function index()
    {
        $details = DetailPeminjaman::with(['peminjaman', 'alat'])->get();
        return response()->json($details);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'Peminjaman_Id' => 'required|exists:peminjaman,Peminjaman_Id',
            'Alat_Id' => 'required|exists:alat,Alat_Id',
            'Jumlah' => 'required|string',
        ]);

        $detail = DetailPeminjaman::create($validated);
        return response()->json($detail, 201);
    }

    public function show($id)
    {
        $detail = DetailPeminjaman::with(['peminjaman', 'alat'])->findOrFail($id);
        return response()->json($detail);
    }

    public function update(Request $request, $id)
    {
        $detail = DetailPeminjaman::findOrFail($id);

        $validated = $request->validate([
            'Peminjaman_Id' => 'sometimes|required|exists:peminjaman,Peminjaman_Id',
            'Alat_Id' => 'sometimes|required|exists:alat,Alat_Id',
            'Jumlah' => 'sometimes|required|string',
        ]);

        $detail->update($validated);
        return response()->json($detail);
    }

    public function destroy($id)
    {
        $detail = DetailPeminjaman::findOrFail($id);
        $detail->delete();
        return response()->json(null, 204);
    }
}
