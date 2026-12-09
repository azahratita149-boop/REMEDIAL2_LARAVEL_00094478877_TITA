<?php

namespace App\Http\Controllers;

use App\Models\paket;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Facades\Redirect;

abstract class Controller
{
    protected $table = 'tb_paket';
    protected $primarykey = 'id_paket';

     public $timestamps = false;
     protected $fillable =[
        'kode_resi',
        'nama_pengirim',
        'tujuan_kota',
        'berat_kg',
        'tanggal_kirim',
        'status',

     ];
}