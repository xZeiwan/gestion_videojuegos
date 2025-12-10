<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VideojuegoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //SUBIR NOTA Seeders con datos de prueba
        // Crear 10 juegos de prueba
        for ($i = 1; $i <= 25; $i++) {
            \App\Models\Videojuego::create([
                'titulo' => 'Juego de Prueba ' . $i,
                'plataforma' => 'PC',
                'desarrollador' => 'Seeder Studio',
                'precio' => rand(10, 60), //Precio aleatorio entre 10 y 60
                'fecha_lanzamiento' => now(),
                'puntuacion' => rand(0, 9)
            ]);
        }
    }
}
