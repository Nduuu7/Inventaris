<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\Jenis;

class JenisBarangController extends Controller
{
    public function jenis() {
        $jenis = DB::table('jenis')->get();
    return view('inventaris.jenis',['jenis'=>$jenis]);
    }

    public function simpanjenis(Request $request){
        $jenis = new Jenis;
        $jenis->id_jenis = $request->id_jenis;
        $jenis->nama_jenis = $request->nama_jenis;
        $jenis->kode_jenis = $request->kode_jenis;
        $jenis->keteranganj = $request->keteranganj;
        $simpan = $jenis->save();

        if($simpan){
            Session::flash('success', 'Data Berhasil Ditambahkan');
            return redirect()->route('inventaris.jenis');
        } else {
            Session::flash('errors', ['' => 'Data Gagal Ditambahkan']);
            return redirect()->route('inventaris.jenis');
        }
    }

    public function editjenis($id_jenis){
        $jenis = Jenis::where('id_jenis', $id_jenis)->first();

        return view('inventaris.editjenis', compact('jenis'));
    }

    public function updatejenis(Request $request ){
        $jenis = Jenis::find($request->id_jenis);
        $jenis->nama_jenis = $request->nama_jenis;
        $jenis->kode_jenis = $request->kode_jenis;
        $jenis->keteranganj = $request->keteranganj;

        if($jenis->update()){
            return redirect()->route('inventaris.jenis')->with(['sukses' => 'Data Berhasil Diubah']);
        }else{
            return redirect()->route('inventaris.jenis')->with(['error' => 'Data Gagal Diubah ']);
        }
    }

    public function hapusjenis($id_jenis){
        $jenis = Jenis::where('id_jenis', $id_jenis)->first();

        if($jenis->delete()){
            return redirect()->route('inventaris.jenis')->with(['sukses' => 'Data Berhasil Dihapus']);
        }else{
            return redirect()->route('inventaris.jenis')->with(['error' => 'Data Gagal DiHapus']);
        }
    }

}
