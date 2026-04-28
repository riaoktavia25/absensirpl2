<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Absensi;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    public function index()
    {
        $siswa = Siswa::orderBy('no_absen')->get();
        return view('absensi.index', compact('siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'status' => 'required|array'
        ]);

        foreach ($request->status as $siswa_id => $status) {

            if (!in_array($status, ['hadir','izin','sakit','alfa'])) {
                continue;
            }

            Absensi::updateOrCreate(
                [
                    'siswa_id' => $siswa_id,
                    'tanggal' => $request->tanggal
                ],
                [
                    'status' => $status
                ]
            );
        }

        return back()->with('success','Absensi berhasil disimpan!');
    }

    // 🔥 EXPORT LENGKAP + RANGE
    public function export(Request $request)
    {
        $type = $request->type;

        if ($type == 'range') {

            $request->validate([
                'dari' => 'required|date',
                'sampai' => 'required|date|after_or_equal:dari'
            ]);

            $start = $request->dari;
            $end = $request->sampai;

        } elseif ($type == 'hari') {

            $start = $request->tanggal;
            $end = $request->tanggal;

        } elseif ($type == 'minggu') {

            $start = Carbon::parse($request->tanggal)->startOfWeek();
            $end = Carbon::parse($request->tanggal)->endOfWeek();

        } elseif ($type == 'bulan') {

            $start = Carbon::parse($request->bulan)->startOfMonth();
            $end = Carbon::parse($request->bulan)->endOfMonth();

        } elseif ($type == 'tahun') {

            $start = Carbon::create($request->tahun)->startOfYear();
            $end = Carbon::create($request->tahun)->endOfYear();

        } else {
            return back()->with('error','Tipe tidak valid');
        }

        $data = Absensi::with('siswa')
            ->whereBetween('tanggal', [$start, $end])
            ->get();

        $filename = "rekap_absensi.csv";

        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
        ];

        $callback = function () use ($data) {
            $file = fopen('php://output', 'w');
            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, ['No','Nama','Tanggal','Status']);

            $no = 1;
            foreach ($data as $row) {
                fputcsv($file, [
                    $no++,
                    optional($row->siswa)->nama,
                    $row->tanggal,
                    ucfirst($row->status)
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}