<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AirSample extends Model
{
    protected $fillable = [
        'kode_sampel',
        'ph',
        'kekeruhan',
        'suhu',
        'status',
        'keterangan'
    ];
}
