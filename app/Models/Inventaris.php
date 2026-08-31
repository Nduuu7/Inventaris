<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Inventaris extends Model
{
    use HasFactory;

    protected $table = 'inventaris';
    protected $primaryKey = 'id_inventaris';
    public function allData(){

        return DB::table('inventaris')
        ->leftJoin('jenis', 'jenis.id_jenis', '=','inventaris.id_jenis' )
        ->leftJoin('ruang', 'ruang.id_ruang', '=','inventaris.id_ruang' )
        ->leftJoin('users', 'users.id','=', 'inventaris.id' )
        ->get();
    }

}
