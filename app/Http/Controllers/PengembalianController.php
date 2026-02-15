<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengembalian::with([
            'peminjaman.user', 
            'peminjaman.detail_peminjaman.alat'
        ]);

        if ($request->has('search')) {
            $query->whereHas('peminjaman.user', function($q) use ($request) {
                $q->where('Nama', 'like', '%' . $request->search . '%');
            });
        }

        $pengembalian = $query->orderBy('created_at', 'desc')->paginate(10);
        return response()->json($pengembalian);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'Peminjaman_Id' => 'required|exists:peminjaman,Peminjaman_Id',
            'Tanggal_Dikembalikan' => 'required|date',
            'Kondisi_Kembali' => 'required|integer',
            'Denda' => 'required|integer',
        ]);

        $pengembalian = Pengembalian::create($validated);
        
        // Auto update peminjaman status to 2 (Returned)
        $peminjaman = \App\Models\Peminjaman::find($validated['Peminjaman_Id']);
        if($peminjaman) {
            $peminjaman->update(['Status' => 2]);
        }

        return response()->json($pengembalian, 201);
    }

    public function show($id)
    {
        $pengembalian = Pengembalian::with('peminjaman')->findOrFail($id);
        return response()->json($pengembalian);
    }

    public function update(Request $request, $id)
    {
        $pengembalian = Pengembalian::findOrFail($id);

        $validated = $request->validate([
            'Peminjaman_Id' => 'sometimes|required|exists:peminjaman,Peminjaman_Id',
            'Tanggal_Dikembalikan' => 'sometimes|required|date',
            'Kondisi_Kembali' => 'sometimes|required|integer',
            'Denda' => 'sometimes|required|integer',
        ]);

        $pengembalian->update($validated);

        return response()->json($pengembalian);
    }

    public function destroy($id)
    {
        $pengembalian = Pengembalian::findOrFail($id);
        $pengembalian->delete();

        return response()->json(null, 204);
    }
}
