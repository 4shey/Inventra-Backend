<?php

namespace App\Http\Controllers;

use App\Models\LogAktifitas;
use Illuminate\Http\Request;

class LogAktifitasController extends Controller
{
    public function index()
    {
        $logs = LogAktifitas::with('user')->latest('Waktu')->paginate(20);
        return response()->json($logs);
    }
}
