<?php

namespace App\Http\Controllers;

use App\Models\AirSample;

class RiwayatController extends Controller
{
    public function index()
    {
        $latest = AirSample::latest()->first();

        $dataSensor = AirSample::orderBy('created_at','desc')
                        ->take(10)
                        ->get();

        $riwayat = AirSample::orderBy('created_at','desc')
                    ->paginate(10);

        return view('dashboard', [
            'latest'     => $latest,
            'statusAir'  => $latest->status ?? '-',
            'keterangan' => $latest->keterangan ?? '-',
            'dataSensor' => $dataSensor,
            'riwayat'    => $riwayat
        ]);
    }

    public function destroy($id)
    {
        AirSample::findOrFail($id)->delete();

        return redirect('/riwayat-sensor#riwayat')
               ->with('success','Data sensor berhasil dihapus');
    }
}
