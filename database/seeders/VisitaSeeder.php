<?php

namespace Database\Seeders;

use App\Models\Mascota;
use App\Models\Solicitud;
use App\Models\Visita;
use Illuminate\Database\Seeder;

class VisitaSeeder extends Seeder
{
    public function run(): void
    {
        $visitas = [
            [
                'mascota' => 'Canela',
                'fecha' => '2026-12-04',
                'hora' => '10:30',
                'tipo' => 'visita',
                'observaciones' => 'Verificación de patio cercado en Jr. Huallayco 458.',
            ],
            [
                'mascota' => 'Simba',
                'fecha' => '2026-12-06',
                'hora' => '16:00',
                'tipo' => 'entrevista',
                'observaciones' => 'Entrevista presencial con el adoptante y revisión de mallas.',
            ],
        ];

        foreach ($visitas as $datos) {
            $mascota = Mascota::where('nombre', $datos['mascota'])->first();
            if (! $mascota) {
                continue;
            }

            $solicitud = Solicitud::where('mascota_id', $mascota->id)
                ->where('estado', 'Aprobada')
                ->first();

            if (! $solicitud) {
                continue;
            }

            Visita::updateOrCreate(
                ['solicitud_id' => $solicitud->id],
                [
                    'fecha' => $datos['fecha'],
                    'hora' => $datos['hora'],
                    'tipo' => $datos['tipo'],
                    'observaciones' => $datos['observaciones'],
                ]
            );
        }
    }
}
