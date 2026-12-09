<?php

namespace App\Http\Controllers;

use App\Models\paket;
use GuzzleHttp\Psr7\Request as Psr7Request;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Override;

class paketcontroller extends Controller
{

    public function index()
    {
      $paket = paket::orderby('id_paket','desc')->get();
      $totalpaket = paket::count();
      $paketdiproses = paket::where(
        'status',
        'diproses'
      )->count();
      return view('index',compact(
        'paket',
        'totalpaket',
        'paketdiproses'
      ));
    }
    public function tambah(){
        return view ('tambah');

    }
    public function simpan(Request $request){
        $validated =$request->validate([
            'kode_resi'=>'required|string|max:20|unique:tb_paket,kode_resi',
            'nama_pengirim'=>'required|string|max:100',
            'tujuan_kota'=>'required|string|max:100',
            'berat_kg'=>'required|integer|min:1',
            'tanggal_kirim'=>'required|date',
            'status'=>'required|in:diproses,terkirim',
        ]);
        paket::create($validated);
        return Redirect('/paket')
        ->with ('success','paket berhasil di tambahkan!');

    }
    public function hapus($id){
        $paket = paket::find0rfail($id);
        $paket ->delete();
         
        return Redirect ('/paket')->with('success','paket berhasil dihapus!');
    }
}
