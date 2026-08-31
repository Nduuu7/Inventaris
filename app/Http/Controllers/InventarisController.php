<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\Inventaris;
use App\Models\Jenis;
use App\Models\User;
use App\Models\Ruang;
use Psy\Command\WhereamiCommand;

class InventarisController extends Controller
{
    public function __construct(){
        $this-> Inventaris = new Inventaris();
    }
    public function inventaris() {
        $inventaris = DB::table('inventaris')->get();
        $data = [
            'inventaris' => $this-> Inventaris->allData()
        ];
    return view('inventaris.inventaris',['inventariss'=>$inventaris],$data);
    }

    public function tambahinventaris() {
        $jenis = Jenis::pluck('nama_jenis', 'id_jenis');
        $inventaris = Inventaris::pluck('keterangan', 'id_inventaris');
        $ruang = Ruang::pluck('nama_ruang', 'id_ruang');
        $users = user::pluck('name','id');
        //$users = user::where('users.id_level', 3)->get('name');
        $selectedID = 0;
       return view('inventaris.tambahinventaris', compact('selectedID','jenis','ruang','users','inventaris'));
        }

    public function simpaninventaris(Request $request){
        $inventaris = new Inventaris;
        $inventaris->id_inventaris = $request->id_inventaris;
        $inventaris->nama = $request->nama;
        $inventaris->kondisi = $request->kondisi;
        $inventaris->keterangan = $request->keterangan;
        $inventaris->jumlah = $request->jumlah;
        $inventaris->id_jenis = $request->id_jenis;
        $inventaris->tanggal_register = $request->tanggal_register;
        $inventaris->id_ruang = $request->id_ruang;
        $inventaris->kode_inventaris = $request->kode_inventaris;
        $inventaris->id = $request->id;
        $simpan = $inventaris->save();

        if($simpan){
            Session::flash('success', 'Data Berhasil Ditambahkan');
            return redirect()->route('inventaris.inventaris');
        } else {
            Session::flash('errors', ['' => 'Data Gagal Ditambahkan']);
            return redirect()->route('inventaris.inventaris');
        }
    }

    public function editinventaris($id_inventaris){
        $inventaris = Inventaris::where('id_inventaris', $id_inventaris)->first();
        $jenis = Jenis::pluck('nama_jenis', 'id_jenis');
        $ruang = Ruang::pluck('nama_ruang', 'id_ruang');
        $users = User::pluck('name', 'id');

        return view('inventaris.editinventaris', compact('inventaris', 'jenis', 'ruang', 'users'));
    }

    public function updateinventaris(Request $request ){
        $inventaris = Inventaris::find($request->id_inventaris);
            $inventaris->id_inventaris = $request->id_inventaris;
            $inventaris->nama = $request->nama;
            $inventaris->kondisi = $request->kondisi;
            $inventaris->keterangan = $request->keterangan;
            $inventaris->jumlah = $request->jumlah;
            $inventaris->id_jenis = $request->id_jenis;
            $inventaris->tanggal_register = $request->tanggal_register;
            $inventaris->id_ruang = $request->id_ruang;
            $inventaris->kode_inventaris = $request->kode_inventaris;
            $inventaris->id = $request->id;

        if($inventaris->update()){
            return redirect()->route('inventaris.inventaris')->with(['sukses' => 'Data Berhasil Diubah']);
        }else{
            return redirect()->route('inventaris.inventaris')->with(['error' => 'Data Gagal Diuabh']);
        }
    }

    public function hapusinventaris($id_inventaris){
        $inventaris = Inventaris::where('id_inventaris', $id_inventaris)->first();

        if($inventaris->delete()){
            return redirect()->route('inventaris.inventaris')->with(['sukses' => 'Data Berhasil Dihapus']);
        }else{
            return redirect()->route('inventaris.inventaris')->with(['error' => 'Data Gagal DiHapus']);
        }
    }

}
