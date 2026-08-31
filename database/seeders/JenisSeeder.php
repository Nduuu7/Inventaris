<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JenisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('jenis')->insert([
            'nama_jenis' => ' Alat Elektronik ',
            'kode_jenis' => ' E1 ',
            'keteranganr' => ' Komputer, Laptop, Proyektor, Printer '
        ]);

        DB::table('jenis')->insert([
            'nama_jenis' => ' Alat Kantor ',
            'kode_jenis' => ' K1 ',
            'keteranganr' => ' Buku, Gunting, Pensil '
        ]);

        DB::table('jenis')->insert([
            'nama_jenis' => ' Alat Mebel',
            'kode_jenis' => ' M1 ',
            'keteranganr' => ' Meja, Kursi, Lemari '
        ]);
    }
}
