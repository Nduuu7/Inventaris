<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Petugas extends Model
{

    public function allData(){

        return DB::table('users')
        ->leftJoin('level', 'level.id_level', 'users.id_level' )
        ->get();
    }

    protected $table='users';
    protected $primaryKey='id';
}
