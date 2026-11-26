<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cliente;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            $clientes =[
                [
                    'nombre' => 'Juan',
                    'apellido' => 'Pérez',
                    'dni' => '12345678',
                    'email' => 'juan.perez@example.com',
                    'telefono' => '123456789'
                ],
                [
                    'nombre' => 'María',
                    'apellido' => 'Gómez',
                    'dni' => '87654321',
                    'email' => 'maria.gomez@example.com',
                    'telefono' => '987654321'
                ],
                [
                    'nombre' => 'Carlos',
                    'apellido' => 'Ramírez',
                    'dni' => '11223344',
                    'email' => 'carlos.ramirez@example.com',
                    'telefono' => '112233445'
                ],
                [
                    'nombre' => 'Ana',
                    'apellido' => 'López',
                    'dni' => '55667788',
                    'email' => 'ana.lopez@example.com',
                    'telefono' => '556677889'
                ]
            ];
            Cliente::insert($clientes);
    }
}
