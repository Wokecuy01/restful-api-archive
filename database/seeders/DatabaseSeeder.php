<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'nisn'=>'0000000000',
            'name' => 'Administrator',
            'email' => 'admin@sekolah.sch.id',
            'password'=> Hash::make('Password123*'),
            'role'=>'admin'
        ]);
    }
}
