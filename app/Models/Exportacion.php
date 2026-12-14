<?php

namespace App\Models;

use App\Jobs\GenerarExportacion;
use App\Services\Exportaciones\TiposExportacion;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Exportacion extends Model
{
    protected $table = 'exportaciones';

    protected $fillable = [
        'user_id', 'tipo', 'filtros', 'estado', 'total', 'procesados', 'ultimo_id',
        'nombre_archivo', 'archivo', 'error', 'terminada_en', 'expira_en',
    ];

    protected function casts(): array
    {
        return [
            'filtros'      => 'array',
            'terminada_en' => 'datetime',
            'expira_en'    => 'datetime',
        ];
    }

    /** Días que se guarda el archivo antes de borrarse solo */
    public const DIAS_GUARDADO = 7;

    public const ESTADOS = [
        'pendiente'  => 'En espera',
        'procesando' => 'Generando',
        'lista'      => 'Lista',
        'fallida'    => 'Falló',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Registra la exportación, la manda a la cola y regresa a la pantalla de "Mis exportaciones".
     * Es lo que llaman los botones de exportar de cada módulo.
     */
    public static function solicitar(string $tipo, ?Request $request = null)
    {
        $definicion = TiposExportacion::de($tipo);
        $filtros = array_filter([
            'search'     => trim((string) $request?->input('search')) ?: null,
            'start_date' => $request?->input('start_date') ?: null,
            'end_date'   => $request?->input('end_date') ?: null,
        ]);

        $exportacion = self::create([
            'user_id'        => auth()->id(),
            'tipo'           => $tipo,
            'filtros'        => $filtros,
            'estado'         => 'pendiente',
            'nombre_archivo' => $definicion['archivo'] . '_' . now()->format('Y-m-d_Hi') . '.' . $definicion['formato'],
        ]);

        GenerarExportacion::dispatch($exportacion->id);

        return redirect()->route('exportaciones.index')->with('success',
            "Estamos generando «{$definicion['titulo']}». Aparecerá aquí cuando esté lista y te avisaremos por correo.");
    }

    public function getTituloAttribute(): string
    {
        return TiposExportacion::de($this->tipo)['titulo'] ?? $this->tipo;
    }

    public function getDescripcionFiltrosAttribute(): string
    {
        return TiposExportacion::subtitulo($this->tipo, $this->filtros ?? []);
    }

    public function getEsZipAttribute(): bool
    {
        return (TiposExportacion::de($this->tipo)['formato'] ?? '') === 'zip';
    }

    public function getPorcentajeAttribute(): ?int
    {
        return $this->total ? (int) min(100, round($this->procesados * 100 / $this->total)) : null;
    }
}
