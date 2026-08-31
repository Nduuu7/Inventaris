<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pegawai;
use App\Models\Inventaris;
use App\Models\Status;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function __construct(){
        $this-> Peminjaman = new Peminjaman();
    }
    public function peminjaman() {
        $peminjaman = DB::table('peminjaman')->get();
       $data = [
            'peminjaman' => $this-> Peminjaman->allData()
        ];
    return view('peminjaman.peminjaman',['peminjamans'=>$peminjaman],$data);
    }

    public function tambahpeminjaman() {
        $pegawai = Pegawai::pluck('nama_pegawai', 'id_pegawai');
        $inventaris = Inventaris::pluck('nama', 'id_inventaris');
        $status = Status::pluck('nama_status', 'id_status');
       $selectedID = 12;
       return view('peminjaman.tambahpeminjaman', compact('selectedID','pegawai','inventaris','status'));
    }

    public function simpanpeminjaman(Request $request){
        $peminjaman = new Peminjaman;
        $peminjaman->id_peminjaman = $request->id_peminjaman;
        $peminjaman->id_inventaris = $request->id_inventaris;
        $peminjaman->tanggal_pinjam = $request->tanggal_pinjam;
        $peminjaman->tanggal_kembali = $request->tanggal_kembali;
        $peminjaman->id_status = $request->id_status;
        $peminjaman->id_pegawai = $request->id_pegawai;
        $peminjaman->jumlah_pinjam= $request->jumlah_pinjam;
        $simpan = $peminjaman->save();

        if($simpan){
            Session::flash('success', 'Data Berhasil Ditambahkan');
            return redirect()->route('peminjaman.peminjaman');
        } else {
            Session::flash('errors', ['' => 'Data Gagal Ditambahkan']);
            return redirect()->route('peminjaman.peminjaman');
        }
    }

    public function editpeminjaman($id_peminjaman){
        $peminjaman = Peminjaman::where('id_peminjaman', $id_peminjaman)->first();
        $pegawai = Pegawai::pluck('nama_pegawai', 'id_pegawai');
        $inventaris = Inventaris::pluck('nama', 'id_inventaris');
        $status = Status::pluck('nama_status', 'id_status');
        return view('peminjaman.editpeminjaman', compact('peminjaman', 'pegawai', 'inventaris', 'status'));
    }

    public function updatepeminjaman(Request $request ){
        $peminjaman = Peminjaman::find($request->id_peminjaman);
        $peminjaman->id_peminjaman = $request->id_peminjaman;
        $peminjaman->id_inventaris = $request->id_inventaris;
        $peminjaman->tanggal_pinjam = $request->tanggal_pinjam;
        $peminjaman->tanggal_kembali = $request->tanggal_kembali;
        $peminjaman->id_status = $request->id_status;
        $peminjaman->id_pegawai = $request->id_pegawai;
        $peminjaman->jumlah_pinjam = $request->jumlah_pinjam;

        if($peminjaman->update()){
            return redirect()->route('peminjaman.peminjaman')->with(['sukses' => 'Data Berhasil Diubah']);
        }else{
            return redirect()->route('peminjaman.peminjaman')->with(['error' => 'Data Gagal Diubah ']);
        }
    }

    public function hapuspeminjaman($id_peminjaman){
        $peminjaman = Peminjaman::where('id_peminjaman', $id_peminjaman)->first();

        if($peminjaman->delete()){
            return redirect()->route('peminjaman.peminjaman')->with(['sukses' => 'Data Berhasil Dihapus']);
        }else{
            return redirect()->route('peminjaman.peminjaman')->with(['error' => 'Data Gagal DiHapus']);
        }
    }

    /*public function terimapeminjaman($id_peminjaman){
        $peminjaman = Peminjaman::where('id_peminjaman', $id_peminjaman)->first();

        if($peminjaman->delete()){
            return redirect()->route('peminjaman.validasi')->with(['sukses' => 'Data Berhasil Dihapus']);
        }else{
            return redirect()->route('peminjaman.validasi')->with(['error' => 'Data Gagal DiHapus']);
        }
    }*/

    //Validasi

    public function validasi() {
        $peminjaman = Peminjaman::where('peminjaman.id_status', 2)
        ->join('pegawai', 'pegawai.id_pegawai', '=' , 'peminjaman.id_pegawai')
        ->join('inventaris', 'inventaris.id_inventaris', '=' , 'peminjaman.id_inventaris')
        ->join('status', 'status.id_status', '=' , 'peminjaman.id_status')
        ->get();
    return view('peminjaman.validasi',['peminjaman'=>$peminjaman]);
    }


    public function editvalidasi($id_peminjaman){
        $peminjaman = Peminjaman::where('id_peminjaman', $id_peminjaman)->first();
        $status = Status::pluck('nama_status', 'id_status');
        $selectedID = 1;
        return view('peminjaman.editvalidasi', compact('peminjaman'), compact('selectedID','status'));
    }

    public function updatevalidasi(Request $request ){
        $peminjaman = Peminjaman::find($request->id_peminjaman);
        $peminjaman->id_status = $request->id_status;

        if($peminjaman->update()){
            return redirect()->route('peminjaman.peminjaman')->with(['sukses' => 'Data Berhasil Diubah']);
        }else{
            return redirect()->route('peminjaman.peminjaman')->with(['error' => 'Data Gagal Diubah ']);
        }
    }

    public function detailpeminjaman($id_peminjaman) {
       $data = [
            'peminjaman' => $this->Peminjaman-> detailData($id_peminjaman)
       ];
    return view('peminjaman.detail_pinjam',$data);

    }

    public function pengembalian() {
        $peminjaman = Peminjaman::where('peminjaman.id_status', 3)
        ->join('pegawai', 'pegawai.id_pegawai', '=' , 'peminjaman.id_pegawai')
        ->join('inventaris', 'inventaris.id_inventaris', '=' , 'peminjaman.id_inventaris')
        ->join('status', 'status.id_status', '=' , 'peminjaman.id_status')
        ->get();
    return view('peminjaman.pengembalian',['peminjaman'=>$peminjaman]);
    }

    public function generatelaporan() {
        $peminjaman = Peminjaman::where('peminjaman.id_status', 3)
        ->join('pegawai', 'pegawai.id_pegawai', '=' , 'peminjaman.id_pegawai')
        ->join('inventaris', 'inventaris.id_inventaris', '=' , 'peminjaman.id_inventaris')
        ->join('status', 'status.id_status', '=' , 'peminjaman.id_status')
        ->get();
    return view('peminjaman.laporan',['peminjaman'=>$peminjaman]);
    }

    public function kembalikan($id_peminjaman){
        $peminjaman = Peminjaman::where('id_peminjaman', $id_peminjaman)->first();
        $status = Status::pluck('nama_status', 'id_status');
        $selectedID = 3;
        return view('peminjaman.editkembali', compact('peminjaman'), compact('selectedID','status'));
    }

    public function updatekembali(Request $request ){
        $peminjaman = Peminjaman::find($request->id_peminjaman);
        $peminjaman->id_status = $request->id_status;

        if($peminjaman->update()){
            return redirect()->route('peminjaman.peminjaman')->with(['sukses' => 'Data Berhasil Diubah']);
        }else{
            return redirect()->route('peminjaman.peminjaman')->with(['error' => 'Data Gagal Diubah ']);
        }
    }
}
