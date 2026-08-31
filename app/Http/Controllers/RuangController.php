<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\Ruang;

class RuangController extends Controller
{
    public function ruang() {
        $ruang = DB::table('ruang')->get();
    return view('inventaris.ruang',['ruang'=>$ruang]);
    }

    public function simpanruang(Request $request){
        $ruang = new Ruang;
        $ruang->id_ruang   = $request->id_ruang;
        $ruang->nama_ruang = $request->nama_ruang;
        $ruang->kode_ruang = $request->kode_ruang;
        $ruang->keteranganr = $request->keteranganr;
        $simpan = $ruang->save();

        if($simpan){
            Session::flash('success', 'Data Berhasil Ditambahkan');
            return redirect()->route('inventaris.ruang');
        } else {
            Session::flash('errors', ['' => 'Data Gagal Ditambahkan']);
            return redirect()->route('inventaris.ruang');
        }
    }

    public function editruang($id_ruang){
       $ruang = Ruang::where('id_ruang', $id_ruang)->first();

        return view('inventaris.editruang', compact('ruang'));
    }

    public function updateruang(Request $request ){
        $ruang = Ruang::find($request->id_ruang);
        $ruang->nama_ruang = $request->nama_ruang;
        $ruang->kode_ruang = $request->kode_ruang;
        $ruang->keteranganr = $request->keteranganr;

        if($ruang->update()){
            return redirect()->route('inventaris.ruang')->with(['sukses' => 'Data Berhasil Diubah']);
        }else{
            return redirect()->route('inventaris.ruang')->with(['error' => 'Data Gagal Diubah ']);
        }
    }

    public function hapusruang($id_ruang){
        $ruang = Ruang::where('id_ruang', $id_ruang)->first();

        if($ruang->delete()){
            return redirect()->route('inventaris.ruang')->with(['sukses' => 'Data Berhasil Dihapus']);
        }else{
            return redirect()->route('inventaris.ruang')->with(['error' => 'Data Gagal DiHapus']);
        }
    }

}
