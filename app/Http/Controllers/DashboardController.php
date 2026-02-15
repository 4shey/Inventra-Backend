<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // General Stats (Absolute Counts)
        $stats = [
            'total_users' => User::count(),
            'total_items' => Alat::count(),
            'total_peminjaman' => Peminjaman::count(), 
            'total_pengembalian' => Pengembalian::count(),
        ];

        // Specific data depending on role
        if ($user->Role === 'Peminjam') {
            $stats['my_pending_requests'] = Peminjaman::where('User_Id', $user->User_Id)
                ->where('Status', 0)
                ->count();
            $stats['my_active_borrowings'] = Peminjaman::where('User_Id', $user->User_Id)
                ->where('Status', 1)
                ->count();
            $stats['my_history'] = Peminjaman::where('User_Id', $user->User_Id)
                ->where('Status', 2)
                ->count();
        }

        // Charts Data: Initialize all 12 months for smooth curves
        $trends = [];
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $currentYear = date('Y');
        
        foreach ($months as $idx => $mName) {
            $monthNum = str_pad($idx + 1, 2, '0', STR_PAD_LEFT);
            $trends["$currentYear-$monthNum"] = [
                'month' => $mName,
                'active' => 0,
                'returned' => 0,
                'total' => 0
            ];
        }

        $borrowingTrendsData = Peminjaman::select(
            DB::raw('DATE_FORMAT(Tanggal_Pinjam, "%Y-%m") as month'),
            DB::raw('sum(case when Status = 1 then 1 else 0 end) as active'),
            DB::raw('sum(case when Status = 2 then 1 else 0 end) as returned'),
            DB::raw('count(*) as total')
        )
        ->whereYear('Tanggal_Pinjam', $currentYear)
        ->groupBy('month')
        ->orderBy('month', 'asc')
        ->get();

        foreach ($borrowingTrendsData as $data) {
            if (isset($trends[$data->month])) {
                $trends[$data->month]['active'] = (int)$data->active;
                $trends[$data->month]['returned'] = (int)$data->returned;
                $trends[$data->month]['total'] = (int)$data->total;
            }
        }

        return response()->json([
            'stats' => $stats,
            'trends' => array_values($trends)
        ]);
    }
}
