<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';

    public function allData(){
    return DB::table('peminjaman')
    ->leftJoin('pegawai', 'pegawai.id_pegawai', '=' , 'peminjaman.id_pegawai')
    ->leftJoin('inventaris', 'inventaris.id_inventaris', '=' , 'peminjaman.id_inventaris')
    ->leftJoin('status', 'status.id_status', '=' , 'peminjaman.id_status')
    ->get();
    }

    public function detailData($id_peminjaman){
        return DB::table('peminjaman')->where('id_peminjaman',$id_peminjaman)
        ->leftJoin('pegawai', 'pegawai.id_pegawai', '=' , 'peminjaman.id_pegawai')
        ->leftJoin('inventaris', 'inventaris.id_inventaris', '=' , 'peminjaman.id_inventaris')
        ->leftJoin('status', 'status.id_status', '=' , 'peminjaman.id_status')
        ->first();
    }

    public function statusData(){
        return DB::table('peminjaman')->where('peminjaman.id_status',2)
        ->join('pegawai', 'pegawai.id_pegawai', '=' , 'peminjaman.id_pegawai')
        ->join('inventaris', 'inventaris.id_inventaris', '=' , 'peminjaman.id_inventaris')
        ->join('status', 'status.id_status', '=' , 'peminjaman.id_status')
        ->get();
    }

}
