<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    // Daftar role
    $roles = ['ao', 'survey', 'ma', 'mb', 'mo', 'gm', 'admin'];

    foreach ($roles as $role) {
      // Buat user untuk setiap role
      $user = User::create([
        'name' => ucfirst($role) . ' User',
        'email' => $role . '@example.com',
        'password' => Hash::make('password'), // Ganti dengan password yang lebih aman
      ]);

      // Assign role ke user (gunakan metode assignRole atau yang relevan jika menggunakan spatie/laravel-permission)
      $user->assignRole($role);
    }
    }
}
