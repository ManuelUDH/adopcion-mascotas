<?php

namespace Database\Seeders;

use App\Models\Mascota;
use Illuminate\Database\Seeder;

class MascotaSeeder extends Seeder
{
    public function run(): void
    {
        $mascotas = [
            ['nombre' => 'Luna', 'especie' => 'Perro', 'raza' => 'Labrador', 'edad_anios' => 2, 'descripcion' => 'Perra juguetona, vacunada y muy cariñosa con niños.', 'requisitos' => 'Patio cercado y compromiso de paseos diarios.', 'refugio' => 'Refugio Patitas', 'estado' => 'En proceso'],
            ['nombre' => 'Michi', 'especie' => 'Gato', 'raza' => 'Siamés', 'edad_anios' => 1, 'descripcion' => 'Gato tranquilo, esterilizado y acostumbrado a interiores.', 'requisitos' => 'Departamento o casa con mallas de protección.', 'refugio' => 'Refugio Patitas', 'estado' => 'Disponible'],
            ['nombre' => 'Canela', 'especie' => 'Perro', 'raza' => 'Cocker Spaniel', 'edad_anios' => 3, 'descripcion' => 'Perra sociable, dócil y acostumbrada a convivir en familia.', 'requisitos' => 'Hogar con tiempo disponible y controles veterinarios.', 'refugio' => 'Refugio Patitas', 'estado' => 'Adoptada'],
            ['nombre' => 'Zeus', 'especie' => 'Perro', 'raza' => 'Pastor Alemán', 'edad_anios' => 2, 'descripcion' => 'Perro activo e inteligente, ideal para caminatas largas.', 'requisitos' => 'Espacio amplio y experiencia previa con perros grandes.', 'refugio' => 'Refugio Patitas', 'estado' => 'En proceso'],
            ['nombre' => 'Kira', 'especie' => 'Gato', 'raza' => 'Angora', 'edad_anios' => 1, 'descripcion' => 'Gata curiosa, cariñosa y con vacunas al día.', 'requisitos' => 'Ambiente seguro en interior y alimentación balanceada.', 'refugio' => 'Refugio Patitas', 'estado' => 'Disponible'],
            ['nombre' => 'Rocky', 'especie' => 'Perro', 'raza' => 'Mestizo', 'edad_anios' => 4, 'descripcion' => 'Perro guardián, noble y muy leal con su familia.', 'requisitos' => 'Espacio amplio y experiencia con perros medianos.', 'refugio' => 'Huellas Felices', 'estado' => 'Disponible'],
            ['nombre' => 'Nala', 'especie' => 'Gato', 'raza' => 'Mestizo', 'edad_anios' => 3, 'descripcion' => 'Gata independiente, limpia y muy tranquila.', 'requisitos' => 'Hogar tranquilo sin perros agresivos.', 'refugio' => 'Huellas Felices', 'estado' => 'En proceso'],
            ['nombre' => 'Simba', 'especie' => 'Gato', 'raza' => 'Naranja Atigrado', 'edad_anios' => 2, 'descripcion' => 'Gato juguetón y sociable con otros gatos.', 'requisitos' => 'Compromiso de cuidado veterinario anual.', 'refugio' => 'Huellas Felices', 'estado' => 'Adoptada'],
            ['nombre' => 'Toby', 'especie' => 'Perro', 'raza' => 'Beagle', 'edad_anios' => 1, 'descripcion' => 'Perro joven lleno de energía y muy amigable.', 'requisitos' => 'Disponibilidad de tiempo para entrenamiento y paseos.', 'refugio' => 'Hogar Animal', 'estado' => 'Disponible'],
            ['nombre' => 'Mía', 'especie' => 'Gato', 'raza' => 'Persa', 'edad_anios' => 2, 'descripcion' => 'Gata de pelo largo, muy dócil y cariñosa.', 'requisitos' => 'Cepillado frecuente y ambiente interior.', 'refugio' => 'Hogar Animal', 'estado' => 'Disponible'],
        ];

        foreach ($mascotas as $mascota) {
            Mascota::updateOrCreate(['nombre' => $mascota['nombre']], $mascota);
        }
    }
}
