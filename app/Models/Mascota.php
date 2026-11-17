<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mascota extends Model
{
    protected $table = 'mascotas';

    protected $fillable = [
        'nombre',
        'especie',
        'raza',
        'edad_anios',
        'descripcion',
        'requisitos',
        'foto',
        'refugio',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'edad_anios' => 'float',
        ];
    }

    public function solicitudes(): HasMany
    {
        return $this->hasMany(Solicitud::class);
    }

    public function scopeDisponibles(Builder $query): Builder
    {
        return $query->where('estado', 'Disponible');
    }

    public function scopeDelRefugio(Builder $query, string $refugio): Builder
    {
        return $query->where('refugio', $refugio);
    }

    public function scopeFiltrar(Builder $query, array $filtros): Builder
    {
        return $query
            ->when(! empty($filtros['especie']), fn ($q) => $q->where('especie', $filtros['especie']))
            ->when(! empty($filtros['raza']), fn ($q) => $q->where('raza', 'like', '%'.$filtros['raza'].'%'))
            ->when(isset($filtros['edad_maxima']) && $filtros['edad_maxima'] !== '', fn ($q) => $q->where('edad_anios', '<=', $filtros['edad_maxima']));
    }

    public function getEdadTextoAttribute(): string
    {
        if ($this->edad_anios < 1) {
            return round($this->edad_anios * 12).' meses';
        }

        $anios = rtrim(rtrim(number_format($this->edad_anios, 1), '0'), '.');

        return $anios.($anios === '1' ? ' año' : ' años');
    }
}
