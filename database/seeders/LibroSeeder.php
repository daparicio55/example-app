<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Autore;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Libro;

class LibroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $libros = [
            [
                'titulo' => 'El Quijote',
                'precio' => 19.99,
                'codigo_sbn' => '1234567890',
                'fecha_publicacion' => '1605-01-16',
                'categoria_id' => Categoria::inRandomOrder()->first()->id,
                'autore_id' => Autore::inRandomOrder()->first()->id,
            ],
            [
                'titulo' => 'Cien Años de Soledad',
                'precio' => 25.99,
                'codigo_sbn' => '0987654321',
                'fecha_publicacion' => '1967-05-30',
                'categoria_id' => Categoria::inRandomOrder()->first()->id,
                'autore_id' => Autore::inRandomOrder()->first()->id,
            ],
            [
                'titulo' => 'La Sombra del Viento',
                'precio' => 22.99,
                'codigo_sbn' => '1122334455',
                'fecha_publicacion' => '2001-04-12',
                'categoria_id' => Categoria::inRandomOrder()->first()->id,
                'autore_id' => Autore::inRandomOrder()->first()->id,
            ],
            [
                'titulo' => 'Donde los árboles cantan',
                'precio' => 18.99,
                'codigo_sbn' => '6677889900',
                'fecha_publicacion' => '2011-09-15',
                'categoria_id' => Categoria::inRandomOrder()->first()->id,
                'autore_id' => Autore::inRandomOrder()->first()->id,
            ],
            [
                'titulo' => 'El Principito',
                'precio' => 15.99,
                'codigo_sbn' => '5544332211',
                'fecha_publicacion' => '1943-04-06',
                'categoria_id' => Categoria::inRandomOrder()->first()->id,
                'autore_id' => Autore::inRandomOrder()->first()->id,
            ],
            [
                'titulo' => '1984',
                'precio' => 20.99,
                'codigo_sbn' => '2233445566',
                'fecha_publicacion' => '1949-06-08',
                'categoria_id' => Categoria::inRandomOrder()->first()->id,
                'autore_id' => Autore::inRandomOrder()->first()->id,
            ]
        ];
        Libro::insert($libros);
    }
}
