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
        $solicitudes = [
            [
                'email' => 'maria.gomez@gmail.com',
                'mascota' => 'Canela',
                'telefono' => '962418320',
                'direccion' => 'Jr. Huallayco 458, Huánuco',
                'vivienda' => 'casa',
                'motivo' => 'Contamos con patio amplio y experiencia cuidando perros pequeños en familia.',
                'estado' => 'Aprobada',
            ],
            [
                'email' => 'carlos.mendoza@gmail.com',
                'mascota' => 'Simba',
                'telefono' => '945123890',
                'direccion' => 'Av. Universitaria 1120, Pillco Marca',
                'vivienda' => 'departamento',
                'motivo' => 'Vivo en departamento con mallas de seguridad y trabajo desde casa.',
                'estado' => 'Aprobada',
            ],
            [
                'email' => 'usuario@adopcion.test',
                'mascota' => 'Nala',
                'telefono' => '999888777',
                'direccion' => 'Jr. Los Pinos 123, Amarilis',
                'vivienda' => 'casa',
                'motivo' => 'Quiero darle un hogar tranquilo con espacio y mucho cariño.',
                'estado' => 'Pendiente',
            ],
            [
                'email' => 'lucia.torres@gmail.com',
                'mascota' => 'Luna',
                'telefono' => '987654321',
                'direccion' => 'Jr. Dos de Mayo 890, Huánuco',
                'vivienda' => 'casa',
                'motivo' => 'Busco una compañera activa para salir a caminar todas las mañanas.',
                'estado' => 'Pendiente',
            ],
            [
                'email' => 'maria.gomez@gmail.com',
                'mascota' => 'Zeus',
                'telefono' => '962418320',
                'direccion' => 'Jr. Huallayco 458, Huánuco',
                'vivienda' => 'casa',
                'motivo' => 'Tenemos jardín cercado y disponibilidad para paseos diarios y entrenamiento.',
                'estado' => 'Pendiente',
            ],
            [
                'email' => 'carlos.mendoza@gmail.com',
                'mascota' => 'Rocky',
                'telefono' => '945123890',
                'direccion' => 'Av. Universitaria 1120, Pillco Marca',
                'vivienda' => 'departamento',
                'motivo' => 'Me gustaría adoptar un perro guardián para acompañarme en casa.',
                'estado' => 'Rechazada',
            ],
        ];

        foreach ($solicitudes as $datos) {
            $usuario = User::where('email', $datos['email'])->first();
            $mascota = Mascota::where('nombre', $datos['mascota'])->first();

            if (! $usuario || ! $mascota) {
                continue;
            }

            Solicitud::updateOrCreate(
                ['user_id' => $usuario->id, 'mascota_id' => $mascota->id],
                [
                    'telefono' => $datos['telefono'],
                    'direccion' => $datos['direccion'],
                    'vivienda' => $datos['vivienda'],
                    'motivo' => $datos['motivo'],
                    'estado' => $datos['estado'],
                ]
            );
        }
    }
}
