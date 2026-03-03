<?php

namespace App\Http\Controllers;

use App\Models\AirSample;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    // ================= DATA SENSOR =================
    public function dataSensorPdf()
    {
        $dataSensor = AirSample::orderBy('created_at','desc')->limit(10)->get();

        return Pdf::loadView(
            'export.data-sensor',   
            compact('dataSensor')
        )->download('data-sensor.pdf');
    }

    // ================= RIWAYAT =================
    public function riwayatSensorPdf()
    {
        $riwayat = AirSample::orderBy('created_at', 'desc')->get();

        return Pdf::loadView(
            'export.riwayat-sensor', 
            compact('riwayat')
        )->download('riwayat-sensor.pdf');
    }
}
