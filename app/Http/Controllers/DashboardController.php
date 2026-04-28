<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Absensi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = Carbon::today()->toDateString();
        $user = auth()->user();

        // ================= SISWA =================
        if ($user->role == 'siswa') {

            $siswa = Siswa::where('nama', $user->nama_lengkap)->first();

            if (!$siswa) {
                return back()->with('error', 'Data siswa tidak ditemukan');
            }

            $hadir = Absensi::where('siswa_id', $siswa->id)->where('status', 'hadir')->count();
            $izin  = Absensi::where('siswa_id', $siswa->id)->where('status', 'izin')->count();
            $sakit = Absensi::where('siswa_id', $siswa->id)->where('status', 'sakit')->count();
            $alfa  = Absensi::where('siswa_id', $siswa->id)->where('status', 'alfa')->count();

            return view('dashboard', compact('hadir','izin','sakit','alfa'));
        }

        // ================= GURU =================
        $totalSiswa = Siswa::count();

        $hadir = Absensi::where('tanggal', $hariIni)->where('status', 'hadir')->count();
        $izin  = Absensi::where('tanggal', $hariIni)->where('status', 'izin')->count();
        $sakit = Absensi::where('tanggal', $hariIni)->where('status', 'sakit')->count();
        $alfa  = Absensi::where('tanggal', $hariIni)->where('status', 'alfa')->count();

        $tidakHadir = $izin + $sakit + $alfa;

        $persen = $totalSiswa > 0 
            ? round(($hadir / $totalSiswa) * 100)
            : 0;

        return view('dashboard', compact(
            'totalSiswa','hadir','izin','sakit','alfa','tidakHadir','persen','hariIni'
        ));
    }
}