<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    // Buat role superadmin jika belum ada
    $superAdminRole = Role::firstOrCreate(['name' => 'superadmin']);

    // Buat user superadmin jika belum ada
    $superAdmin = User::firstOrCreate([
      'email' => 'superadmin@example.com'
    ], [
      'name' => 'Super Admin',
      'password' => Hash::make('password') // Ganti dengan password yang aman
    ]);

    // Assign role superadmin ke user superadmin
    $superAdmin->assignRole($superAdminRole);
  }
}
