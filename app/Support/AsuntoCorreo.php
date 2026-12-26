<?php

namespace App\Support;

use Carbon\Carbon;

/**
 * Asuntos de correo que dicen todo sin abrir el correo:
 * "Vacaciones aprobadas · María López · 23 al 27 dic".
 */
class AsuntoCorreo
{
    private const MESES = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];

    /** Une las partes que no estén vacías con " · ". */
    public static function armar(?string ...$partes): string
    {
        return implode(' · ', array_filter(array_map(fn ($p) => trim((string) $p), $partes), fn ($p) => $p !== ''));
    }

    /** "23 dic", "23 al 27 dic", "29 dic al 3 ene". */
    public static function rango($inicio, $fin = null): string
    {
        if (! $inicio) {
            return '';
        }

        $i = Carbon::parse($inicio);
        $f = $fin ? Carbon::parse($fin) : $i;

        if ($i->isSameDay($f)) {
            return self::dia($i);
        }

        return $i->month === $f->month && $i->year === $f->year
            ? "{$i->day} al " . self::dia($f)
            : self::dia($i) . ' al ' . self::dia($f);
    }

    /** "23 dic" (+ hora si viene: "23 dic, 10:30"). */
    public static function dia($fecha, ?string $hora = null): string
    {
        if (! $fecha) {
            return '';
        }

        $d = Carbon::parse($fecha);
        $texto = $d->day . ' ' . self::MESES[$d->month - 1];

        return $hora ? $texto . ', ' . substr($hora, 0, 5) : $texto;
    }

    /** "Brandon Javier Devora Lucio" → "Brandon Devora" (nombre y primer apellido, si se puede). */
    public static function nombre(?string $nombre): string
    {
        $partes = preg_split('/\s+/', trim((string) $nombre)) ?: [];

        return match (true) {
            count($partes) >= 4 => $partes[0] . ' ' . $partes[2],
            count($partes) === 3 => $partes[0] . ' ' . $partes[1],
            default => implode(' ', $partes),
        };
    }
}
