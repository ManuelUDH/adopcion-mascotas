<?php

namespace Database\Seeders;

use App\Models\Mascota;
use Illuminate\Database\Seeder;

class MascotaSeeder extends Seeder
{
    public function run(): void
    {
        $mascotas = [
            ['nombre' => 'Luna', 'especie' => 'Perro', 'raza' => 'Labrador', 'edad_anios' => 2, 'descripcion' => 'Perra juguetona y cariñosa.', 'refugio' => 'Refugio Patitas', 'estado' => 'Disponible'],
            ['nombre' => 'Michi', 'especie' => 'Gato', 'raza' => 'Siamés', 'edad_anios' => 1, 'descripcion' => 'Gato tranquilo, le gusta dormir.', 'refugio' => 'Refugio Patitas', 'estado' => 'Disponible'],
            ['nombre' => 'Rocky', 'especie' => 'Perro', 'raza' => 'Mestizo', 'edad_anios' => 4, 'descripcion' => 'Perro guardián, muy leal.', 'refugio' => 'Huellas Felices', 'estado' => 'Disponible'],
            ['nombre' => 'Nala', 'especie' => 'Gato', 'raza' => 'Mestizo', 'edad_anios' => 3, 'descripcion' => 'Gata independiente y limpia.', 'refugio' => 'Huellas Felices', 'estado' => 'En proceso'],
            ['nombre' => 'Toby', 'especie' => 'Perro', 'raza' => 'Beagle', 'edad_anios' => 0.5, 'descripcion' => 'Cachorro lleno de energía.', 'refugio' => 'Hogar Animal', 'estado' => 'Disponible'],
            ['nombre' => 'Mía', 'especie' => 'Gato', 'raza' => 'Persa', 'edad_anios' => 2, 'descripcion' => 'Gata de pelo largo, muy dócil.', 'refugio' => 'Hogar Animal', 'estado' => 'Disponible'],
        ];

        foreach ($mascotas as $mascota) {
            Mascota::updateOrCreate(['nombre' => $mascota['nombre']], $mascota);
        }
    }
}
