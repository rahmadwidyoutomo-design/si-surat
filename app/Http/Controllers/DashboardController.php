<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Models\SuratMasuk;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $data = [
            'totalSurat' => Surat::count(),
            'totalSuratMasuk' => SuratMasuk::count(),
            'totalUser' => User::count(),
            'suratBulanIni' => Surat::whereMonth('created_at', now()->month)->count(),
        ];

        if ($user->role !== 'admin') {
            $data['suratMasukBelumDibaca'] = SuratMasuk::where('ditujukan_kepada', $user->id)
                ->where('status', 'belum_dibaca')->count();
        }

        return view('dashboard', compact('data'));
    }
}
