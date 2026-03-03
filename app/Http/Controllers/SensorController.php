<?php

namespace App\Http\Controllers;

use App\Models\AirSample;
use Illuminate\Http\Request;

class SensorController extends Controller
{
    public function store(Request $request)
{
    $request->validate([
        'ph' => 'required|numeric',
        'kekeruhan' => 'required|numeric',
        'suhu' => 'required|numeric',
    ]);

    // GENERATE KODE SAMPEL BERURUT
    $last = AirSample::latest('id')->first();
    $nextNumber = $last ? $last->id + 1 : 1;

    $kodeSampel = 'S-' . $nextNumber;

    // EVALUASI KUALITAS AIR
    $hasil = $this->evaluasiKualitas(
        $request->ph,
        $request->kekeruhan,
        $request->suhu
    );

    // SIMPAN KE DATABASE
    AirSample::create([
        'kode_sampel' => $kodeSampel, 
        'ph' => $request->ph,
        'kekeruhan' => $request->kekeruhan,
        'suhu' => $request->suhu,
        'status' => $hasil['status'],
        'keterangan' => $hasil['keterangan'],
    ]);

    return redirect()->back()->with('success', 'Data sampel berhasil disimpan');
}

    private function evaluasiKualitas($ph, $kekeruhan, $suhu)
    {
        $alasan = [];

        if ($ph < 6.5 || $ph > 8.5) {
            $alasan[] = 'Nilai pH di luar batas normal';
        }
        if ($kekeruhan > 5) {
            $alasan[] = 'Kekeruhan melebihi 5 NTU';
        }
        if ($suhu > 30) {
            $alasan[] = 'Suhu melebihi 30°C';
        }

        if (empty($alasan)) {
            return [
                'status' => 'Layak',
                'keterangan' => 'Kualitas air memenuhi standar kelayakan'
            ];
        }

        return [
            'status' => 'Tidak Layak',
            'keterangan' => implode(', ', $alasan)
        ];
    }
}
