<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Users1;
use Illuminate\Support\Facades\Hash;

class Users1Seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Users1::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'nama_petugas' => 'M. Alfarisi Ridhan Daulabi'
        ]);
    }
}
