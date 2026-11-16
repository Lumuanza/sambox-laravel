<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Usuário administrador
        |--------------------------------------------------------------------------
        */

        User::create([
            'name' => 'Administrador',
            'email' => 'admin@sistema.test',
            'password' => Hash::make('password'),
        ]);

        /*
        |--------------------------------------------------------------------------
        | Dados iniciais do sistema
        |--------------------------------------------------------------------------
        */

        $this->call([
            FeeTypeSeeder::class,
            PaymentMethodSeeder::class,
            FeeConfigSeeder::class,
            StudentSeeder::class,
        ]);
    }
}
