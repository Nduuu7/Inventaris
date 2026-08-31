<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RuangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('ruang')->insert([
            'nama_ruang' => ' Ruang 1 ',
            'kode_ruang' => ' E1 ',
            'keteranganr' => 'Elektronik '
        ]);

        DB::table('ruang')->insert([
            'nama_ruang' => ' Ruang 2 ',
            'kode_ruang' => ' K1 ',
            'keteranganr' => ' Alat Kantor '
        ]);

        DB::table('ruang')->insert([
            'nama_ruang' => ' Ruang 3 ',
            'kode_ruang' => ' M1 ',
            'keteranganr' => ' Mebel'
        ]);
    }
}
