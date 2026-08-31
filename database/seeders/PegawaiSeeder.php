<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class PegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('pegawai')->insert([
            'nama_pegawai' => 'pegawai1',
            'nip' => '12345',
            'alamat' => 'Jawa Tengah'
        ]);

        DB::table('pegawai')->insert([
            'nama_pegawai' => 'pegawai2',
            'nip' => '12123',
            'alamat' => 'Jawa Barat'
        ]);

        DB::table('pegawai')->insert([
            'nama_pegawai' => 'pegawai3',
            'nip' => '12124',
            'alamat' => 'Jawa Timur'
        ]);
    }
}
