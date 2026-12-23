<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ImportacionEmpleados extends Model
{
    protected $table = 'importaciones_empleados';

    protected $fillable = [
        'user_id', 'archivo_original', 'estado', 'filas', 'resumen',
        'credenciales', 'credenciales_expiran_en', 'aplicada_en',
    ];

    protected $casts = [
        'filas'                   => 'array',
        'resumen'                 => 'array',
        'credenciales_expiran_en' => 'datetime',
        'aplicada_en'             => 'datetime',
    ];

    /** Horas que se guarda el archivo de contraseñas temporales */
    public const HORAS_CREDENCIALES = 48;

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id')->withoutGlobalScope('activo');
    }

    public function getListasAttribute(): int
    {
        return collect($this->filas)->filter(fn ($f) => empty($f['errores']))->count();
    }

    public function getConErrorAttribute(): int
    {
        return collect($this->filas)->filter(fn ($f) => ! empty($f['errores']))->count();
    }

    public function getConAvisoAttribute(): int
    {
        return collect($this->filas)->filter(fn ($f) => empty($f['errores']) && ! empty($f['avisos']))->count();
    }

    public function tieneCredenciales(): bool
    {
        return $this->credenciales && Storage::disk('local')->exists($this->credenciales);
    }

    public function borrarCredenciales(): void
    {
        if ($this->credenciales) {
            Storage::disk('local')->delete($this->credenciales);
        }

        $this->forceFill(['credenciales' => null, 'credenciales_expiran_en' => null])->save();
    }
}
