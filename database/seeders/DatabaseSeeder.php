<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // GANTI password ini sebelum deploy!
        $admin = User::firstOrCreate(
            ['email' => 'admin@sim.test'],
            ['name' => 'Admin SIM', 'password' => Hash::make('password')]
        );
        $admin->forceFill(['role' => 'admin'])->save();

        $this->call([ProdiSeeder::class, MahasiswaSeeder::class]);
    }
}
