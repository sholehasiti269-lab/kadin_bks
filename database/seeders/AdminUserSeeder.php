<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan akun hanya dibuat jika belum ada
        if (! DB::table('users')->where('email', 'admin@kadin.com')->exists()) {
             DB::table('users')->insert([
                'name' => 'Kadin Admin',
                'email' => 'admin@kadin.com', // Kredensial Login Anda
                'password' => Hash::make('password'), // Password: 'password'
                'role' => 'admin', // Sesuai dengan logic di AuthController.php
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}