<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class Solicitud extends Model
{
    protected $table = 'solicitudes';

    protected $fillable = [
        'user_id',
        'mascota_id',
        'telefono',
        'direccion',
        'vivienda',
        'motivo',
        'estado',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function mascota(): BelongsTo
    {
        return $this->belongsTo(Mascota::class);
    }

    public function visitas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Visita::class);
    }

    public static function registrar(User $user, array $datos): self
    {
        return DB::transaction(function () use ($user, $datos) {
            $solicitud = self::create([
                'user_id' => $user->id,
                'mascota_id' => $datos['mascota'],
                'telefono' => $datos['telefono'],
                'direccion' => $datos['direccion'],
                'vivienda' => $datos['vivienda'],
                'motivo' => $datos['motivo'],
                'estado' => 'Pendiente',
            ]);

            Mascota::whereKey($datos['mascota'])->update(['estado' => 'En proceso']);

            return $solicitud;
        });
    }
}
