<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class PegawaiController extends Controller
{
    public function pegawai() {
        $pegawai = DB::table('pegawai')->get();
    return view('pegawai.pegawai',['pegawai'=>$pegawai]);
    }

    public function simpanpegawai(Request $request){
        $pegawai = new Pegawai;
        $pegawai->id_pegawai = $request->id_pegawai;
        $pegawai->nama_pegawai = $request->nama_pegawai;
        $pegawai->nip = $request->nip;
        $pegawai->alamat = $request->alamat;
        $simpan = $pegawai->save();

        if($simpan){
            Session::flash('success', 'Data Berhasil Ditambahkan');
            return redirect()->route('pegawai.pegawai');
        } else {
            Session::flash('errors', ['' => 'Data Gagal Ditambahkan']);
            return redirect()->route('pegawai.pegawai');
        }
    }

    public function editpegawai($id_pegawai){
        $pegawai = Pegawai::where('id_pegawai', $id_pegawai)->first();

        return view('pegawai.editpegawai', compact('pegawai'));
    }

    public function updatepegawai(Request $request ){
        $pegawai = Pegawai::find($request->id_pegawai);
        $pegawai->nama_pegawai = $request->nama_pegawai;
        $pegawai->nip = $request->nip;
        $pegawai->alamat = $request->alamat;

        if($pegawai->update()){
            return redirect()->route('pegawai.pegawai')->with(['sukses' => 'Data Berhasil Diubah']);
        }else{
            return redirect()->route('pegawai.pegawai')->with(['error' => 'Data Gagal Diubah ']);
        }
    }

    public function hapuspegawai($id_pegawai){
        $pegawai = Pegawai::where('id_pegawai', $id_pegawai)->first();

        if($pegawai->delete()){
            return redirect()->route('pegawai.pegawai')->with(['sukses' => 'Data Berhasil Dihapus']);
        }else{
            return redirect()->route('pegawai.pegawai')->with(['error' => 'Data Gagal DiHapus']);
        }
    }
}
