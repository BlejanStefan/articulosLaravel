<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Stefan Blejan',
            'email' => 'stefan@mail.com',
            'password' => 'pass1234',
            'rol' => 'admin'
        ]);
        User::create([
            'name' => 'Miguel Arenas',
            'email' => 'miguel@mail.com',
            'password' => 'pass1234',
            'rol' => 'user'
        ]);
        User::create([
            'name' => 'Ernesto Lahoz',
            'email' => 'ernesto@mail.com',
            'password' => 'pass1234',
            'rol' => 'user'
        ]);
    }
}
