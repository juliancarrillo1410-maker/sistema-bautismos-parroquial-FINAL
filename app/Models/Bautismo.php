<?php

namespace App\Models;

use App\Support\Texto;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bautismo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'bautismos';

    protected $fillable = [
        'nombres', 'apellido_paterno', 'apellido_materno',
        'nombre_padre', 'nombre_madre',
        'fecha_bautismo', 'lugar_bautismo', 'parroquia', 'sacerdote',
        'libro', 'pagina', 'acta',
    ];

    protected function casts(): array
    {
        return [
            'fecha_bautismo' => 'date',
            'libro' => 'integer',
            'pagina' => 'integer',
            'acta' => 'integer',
        ];
    }

    /** Columnas por las que se permite ordenar la tabla. */
    public const ORDENES = [
        'nombre' => ['apellido_paterno', 'apellido_materno', 'nombres'],
        'fecha' => ['fecha_bautismo'],
        'libro' => ['libro', 'pagina', 'acta'],
        'registro' => ['created_at'],
    ];

    protected static function booted(): void
    {
        static::saving(function (Bautismo $bautismo) {
            $bautismo->nombre_busqueda = Texto::normalizar($bautismo->nombre_completo);
        });
    }

    public function padrinos(): HasMany
    {
        return $this->hasMany(Padrino::class)->orderBy('orden')->orderBy('id');
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->nombres} {$this->apellido_paterno} {$this->apellido_materno}");
    }

    /** Búsqueda por nombre: cada palabra debe aparecer en el nombre completo. */
    public function scopeBuscarNombre(Builder $query, ?string $texto): Builder
    {
        foreach (array_filter(explode(' ', Texto::normalizar($texto))) as $palabra) {
            $query->where('nombre_busqueda', 'like', '%'.$palabra.'%');
        }

        return $query;
    }

    /**
     * Aplica los filtros combinables de la tabla de bautizados.
     *
     * @param  array{q?:string,desde?:string,hasta?:string,libro?:int,pagina?:int,acta?:int}  $filtros
     */
    public function scopeFiltrar(Builder $query, array $filtros): Builder
    {
        return $query
            ->when($filtros['q'] ?? null, fn ($q, $v) => $q->buscarNombre($v))
            ->when($filtros['desde'] ?? null, fn ($q, $v) => $q->whereDate('fecha_bautismo', '>=', $v))
            ->when($filtros['hasta'] ?? null, fn ($q, $v) => $q->whereDate('fecha_bautismo', '<=', $v))
            ->when($filtros['libro'] ?? null, fn ($q, $v) => $q->where('libro', $v))
            ->when($filtros['pagina'] ?? null, fn ($q, $v) => $q->where('pagina', $v))
            ->when($filtros['acta'] ?? null, fn ($q, $v) => $q->where('acta', $v));
    }

    public function scopeOrdenar(Builder $query, string $columna, string $direccion): Builder
    {
        $direccion = $direccion === 'desc' ? 'desc' : 'asc';
        foreach (self::ORDENES[$columna] ?? self::ORDENES['nombre'] as $campo) {
            $query->orderBy($campo, $direccion);
        }

        return $query->orderBy('id', $direccion);
    }
}
