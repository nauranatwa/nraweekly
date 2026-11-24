<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mahasiswas')->insert([
                'nama' => 'Naura Natwa',
                'nim' => 13242520052,
                'prodi' => 'TI',
                'email' => 'nauranatss@gmail.com',
                'nohp' => '085657437308',
                'foto' => 'foto/naura.jpg',
        ]);

        //Eloquent
        Mahasiswa::create([
            'nama' => 'Natwa Aisyifa',
            'nim' => 132425200521,
            'prodi' => 'TI',
            'email' => 'nauranats@gmail.com',
            'nohp' => '085657437308',
            'foto' => 'foto/naura.jpg',
        ]);
    }
}
