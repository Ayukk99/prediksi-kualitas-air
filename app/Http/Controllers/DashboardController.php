<?php

namespace App\Http\Controllers;

use App\Models\AirSample;

class DashboardController extends Controller
{
    public function index()
    {
        // 10 data terbaru
        $dataSensor = AirSample::orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Riwayat (pagination)
        $riwayat = AirSample::orderBy('created_at', 'desc')
            ->paginate(10);

        // Data terbaru (UNTUK STATUS CARD)
        $latest = AirSample::latest()->first();

        $statusAir = $latest->status ?? '-';
        $keterangan = $latest->keterangan ?? '-';

        return view('dashboard', compact(
            'dataSensor',
            'riwayat',
            'latest',
            'statusAir',
            'keterangan'
        ));
    }

    /**
     * DATA REALTIME GRAFIK
     */
    public function grafikRealtime()
    {
        $data = AirSample::orderBy('created_at', 'desc')
            ->take(10)
            ->get()
            ->reverse();

        return response()->json([
            'labels' => $data->pluck('created_at')->map(fn($d) => $d->format('H:i')),
            'ph' => $data->pluck('ph'),
            'kekeruhan' => $data->pluck('kekeruhan'),
            'suhu' => $data->pluck('suhu'),
        ]);
    }
}
