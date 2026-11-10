<?php

namespace Database\Seeders;

use App\Models\Mascota;
use App\Models\Solicitud;
use App\Models\User;
use Illuminate\Database\Seeder;

class SolicitudSeeder extends Seeder
{
    public function run(): void
    {
        $usuario = User::where('email', 'usuario@adopcion.test')->first();
        $mascota = Mascota::where('nombre', 'Nala')->first();

        if (! $usuario || ! $mascota) {
            return;
        }

        Solicitud::updateOrCreate(
            ['user_id' => $usuario->id, 'mascota_id' => $mascota->id],
            [
                'telefono' => '999888777',
                'direccion' => 'Jr. Los Pinos 123',
                'vivienda' => 'casa',
                'motivo' => 'Quiero darle un hogar con espacio y mucho cariño.',
                'estado' => 'Pendiente',
            ]
        );
    }
}
