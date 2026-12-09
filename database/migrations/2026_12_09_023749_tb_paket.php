<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        schema::create('tb_paket', function(Blueprint $table){
            $table->id('id_paket');
            $table->string('kode_resi,20')->unique();
            $table->string('nama_pengirim',100);
            $table->string('tujuan_kota',100);
            $table->integer('berat_kg');
            $table->date('tanggal_kirim');
            $table->enum('status',['diproses', 'terkirim'])
            ->default('diproses');
            $table->timestamps();
        });
    }

   
    public function down(): void
    {
    Schema ::dropIfExists('tb_paket');                                                          
    }
};
