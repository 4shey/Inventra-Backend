<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'petugas', 'detail_peminjaman.alat', 'pengembalian']);

        // Search logic based on role
        if ($request->has('search') && $request->search !== "") {
            $searchTerm = $request->search;
            $user = $request->user();

            if ($user && $user->Role === 'Peminjam') {
                // Search by Item Name for Peminjam
                $query->whereHas('detail_peminjaman.alat', function($q) use ($searchTerm) {
                    $q->where('Nama_Alat', 'like', '%' . $searchTerm . '%');
                });
            } else {
                // Search by User Name for Admin/Petugas
                $query->whereHas('user', function($q) use ($searchTerm) {
                    $q->where('Nama', 'like', '%' . $searchTerm . '%');
                });
            }
        }

        // Check user role: Peminjam only sees their own
        $user = $request->user();
        if ($user && $user->Role === 'Peminjam') {
            $query->where('User_Id', $user->User_Id);
        }

        // Add Status Filter
        if ($request->has('status') && $request->status !== "") {
            $status = $request->status;
            if ($status === 'active') {
                $query->where('Status', 1);
            } elseif ($status === 'returned') {
                $query->where('Status', 2);
            } elseif ($status === 'pending') {
                $query->where('Status', 0);
            } elseif (is_numeric($status)) {
                $query->where('Status', $status);
            }
        }

        $peminjaman = $query->orderBy('created_at', 'desc')->paginate(10);
        return response()->json($peminjaman);
    }

    public function store(Request $request)
    {
        // If Peminjam, force User_Id to be themselves before validation
        if ($request->user()->Role === 'Peminjam') {
            $request->merge([
                'User_Id' => $request->user()->User_Id,
                'Status' => 0 // Force pending
            ]);
        }

        $validated = $request->validate([
            'User_Id' => 'required|exists:users,User_Id', // Fixed table name to 'users'
            'Petugas_Id' => 'nullable|exists:users,User_Id',
            'Tanggal_Pinjam' => 'required|date',
            'Tanggal_Kembali' => 'required|date',
            'Status' => 'required|integer',
        ]);

        $peminjaman = Peminjaman::create($validated);

        // If details are sent with request (optional but good for UX)
        // Access 'details' array if exists: [{Alat_Id, Jumlah}]
        if ($request->has('details')) {
             foreach ($request->details as $item) {
                 \App\Models\DetailPeminjaman::create([
                     'Peminjaman_Id' => $peminjaman->Peminjaman_Id,
                     'Alat_Id' => $item['Alat_Id'],
                     'Jumlah' => $item['Jumlah']
                 ]);
             }
        }

        return response()->json($peminjaman, 201);
    }

    public function show($id)
    {
        $peminjaman = Peminjaman::with(['user', 'petugas', 'detailPeminjaman.alat', 'pengembalian'])->findOrFail($id);
        return response()->json($peminjaman);
    }

    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $validated = $request->validate([
            'User_Id' => 'sometimes|required|exists:users,User_Id',
            'Petugas_Id' => 'nullable|exists:users,User_Id',
            'Tanggal_Pinjam' => 'sometimes|required|date',
            'Tanggal_Kembali' => 'sometimes|required|date',
            'Status' => 'sometimes|required|integer',
        ]);

        $peminjaman->update($validated);

        return response()->json($peminjaman);
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();
        
        return response()->json(null, 204);
    }
}
