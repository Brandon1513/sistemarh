<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Comando que muestra una frase inspiradora cada hora
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();


// Periodos de vacaciones: crea (o activa) el de quien cumple aniversario; se pone al corriente si faltó algún día
Schedule::command('periodos:activar')->dailyAt('06:20')->withoutOverlapping();


// Revisa cada minuto si hay comunicados programados cuya hora ya llegó
Schedule::command('comunicados:publicar-programados')->everyMinute()->withoutOverlapping();

// Manda los correos pendientes de la cola. Termina cuando ya no hay nada o a los 40 segundos,
// para que la siguiente vuelta del despertador no se encime.
Schedule::command('queue:work --stop-when-empty --max-time=40 --tries=3')
    ->everyMinute()
    ->withoutOverlapping();

// Celebraciones: cumpleaños y aniversarios cada mañana, y la lista el día 1
Schedule::command('celebraciones:publicar-dia')->dailyAt('07:00')->withoutOverlapping();
Schedule::command('celebraciones:lista-mes')->monthlyOn(1, '07:05')->withoutOverlapping();

// Excel de todos los empleados (activos e inactivos) para RH y nómina: el 1 y el 16 de cada mes
Schedule::command('empleados:reporte-quincenal')->cron('30 7 1,16 * *')->withoutOverlapping();

// Exportaciones: borra las vencidas (7 días) y marca las atoradas
Schedule::command('exportaciones:limpiar')->dailyAt('03:10');

Schedule::command('empleados:limpiar-credenciales')->hourly();
