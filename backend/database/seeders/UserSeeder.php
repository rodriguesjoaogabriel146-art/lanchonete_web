<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@administrador.com.br'], // chave de busca
            [
                'name' => 'Admin',
                'email' => 'admin@administrador.com.br', // mesmo valor
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );
    }
}
