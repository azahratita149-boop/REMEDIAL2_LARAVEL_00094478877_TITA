<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class paket extends Model
{
    protected $table ='tb_paket';

    protected $primaryKey = 'id_paket';

    public $timestamps = false;
    protected $fillable = [
        'kode_resi',
        'nama_pengirim',
        'tujuan_kota',
        'berat_kg',
        'tanggal_kirim',
        'status'
    ];
}
