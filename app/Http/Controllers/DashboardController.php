<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Sepeda;
use App\Models\JenisSepeda;
use App\Models\Penyewaan;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::user()->role == 'admin') {
            $totalSepeda = Sepeda::count();
            $totalJenisSepeda = JenisSepeda::count();
            $totalPenyewaan = Penyewaan::count();

            return view('dashboard', compact('totalSepeda', 'totalJenisSepeda', 'totalPenyewaan'));
        } else {
            $penyewaanAktif = Penyewaan::where('user_id', Auth::id())
                ->where('status', 'sewa')
                ->count();

            $totalPenyewaanUser = Penyewaan::where('user_id', Auth::id())->count();

            $penyewaanDikembalikan = Penyewaan::where('user_id', Auth::id())
                ->where('status', 'kembali')
                ->count();

            return view('dashboard', compact('penyewaanAktif', 'totalPenyewaanUser', 'penyewaanDikembalikan'));
        }
    }
}
