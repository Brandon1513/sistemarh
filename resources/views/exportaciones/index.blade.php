@php
    use App\Models\Exportacion;

    // Estado → [fondo, color, ícono]
    $estilos = [
        'pendiente'  => ['#f0ecf3', '#7a6682', 'reloj'],
        'procesando' => ['#e0eaff', '#2b4c9b', 'actualizar'],
        'lista'      => ['#e6f4ec', '#1b6b38', 'check_circulo'],
        'fallida'    => ['#fce8ee', '#AA4969', 'alerta'],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="flex items-center gap-2 text-xl font-semibold leading-tight text-gray-800">
                <span style="color:#6A2C75;"><x-icono nombre="descargas" clase="w-5 h-5" /></span> Mis exportaciones
            </h2>
            <span class="px-3 py-1 text-sm font-medium rounded-full" style="background:#f3eef5; color:#6A2C75;">
                Se guardan {{ Exportacion::DIAS_GUARDADO }} días
            </span>
        </div>
    </x-slot>

    <style>
        :root { --brand:#6A2C75; --brand-dark:#541f5c; --brand-light:#f3eef5; --gold:#D6A644; --rose:#AA4969; --beige-light:#f7f3ef; --border:#e6d9ed; --text:#2c1a30; --muted:#7a6682; }
        .card { background:#fff; border-radius:16px; border:1px solid var(--border); box-shadow:0 1px 3px rgba(106,44,117,.08),0 8px 28px rgba(106,44,117,.07); overflow:hidden; }
        .fila { display:grid; grid-template-columns:minmax(0,1fr) 180px 150px; gap:16px; align-items:center; padding:16px 24px; border-bottom:1px solid #f0e6f5; }
        .fila:last-child { border-bottom:none; }
        @media(max-width:768px){ .fila { grid-template-columns:minmax(0,1fr); gap:10px; } }
        .titulo { font-size:14.5px; font-weight:700; color:var(--text); }
        .detalle { font-size:12.5px; color:var(--muted); margin-top:3px; }
        .error { display:flex; align-items:flex-start; gap:6px; font-size:12.5px; color:var(--rose); margin-top:6px; }
        .error svg { margin-top:1px; flex-shrink:0; }
        .chip { display:inline-flex; align-items:center; gap:5px; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:700; }
        .girando { animation: girar 1.4s linear infinite; }
        @keyframes girar { to { transform: rotate(360deg); } }
        .barra { height:6px; border-radius:6px; background:var(--brand-light); overflow:hidden; margin-top:7px; }
        .barra > div { height:100%; background:linear-gradient(90deg, var(--brand), var(--gold)); }
        .btn { display:inline-flex; align-items:center; justify-content:center; gap:6px; height:36px; padding:0 16px; border-radius:8px; font-size:13px; font-weight:600; text-decoration:none; background:var(--brand); color:#fff; }
        .btn:hover { background:var(--brand-dark); color:#fff; }
        .vence { font-size:11.5px; color:var(--muted); margin-top:5px; text-align:center; }
        .alert { display:flex; align-items:center; gap:8px; padding:12px 16px; border-radius:10px; font-size:13.5px; margin-bottom:16px; }
        .alert svg { flex-shrink:0; }
        .alert-success { background:#e8f5ee; color:#1b6b38; border:1px solid #b3dfc3; }
        .alert-warning { background:#faf3e0; color:#7a5a12; border:1px solid #EED39B; }
        .vacio { text-align:center; padding:56px 24px; color:var(--muted); }
        .vacio-icono { width:56px; height:56px; border-radius:16px; background:var(--brand-light); color:var(--brand); display:flex; align-items:center; justify-content:center; margin:0 auto 12px; }
        .nota { display:flex; align-items:flex-start; gap:7px; font-size:12.5px; color:var(--muted); margin:14px 4px 0; }
        .nota svg { margin-top:1px; flex-shrink:0; }
    </style>

    <div class="py-10" style="background-image:url('{{ asset('images/background-pattern.png') }}'); min-height:calc(100vh - 64px);">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="alert alert-success"><x-icono nombre="check_circulo" />{{ session('success') }}</div>
            @endif
            @if(session('warning'))
                <div class="alert alert-warning"><x-icono nombre="alerta" />{{ session('warning') }}</div>
            @endif

            <div class="card">
                @forelse($exportaciones as $e)
                    @php [$fondo, $color, $icono] = $estilos[$e->estado] ?? $estilos['pendiente']; @endphp
                    <div class="fila">
                        <div style="min-width:0;">
                            <div class="titulo">{{ $e->titulo }}</div>
                            <div class="detalle">
                                {{ $e->descripcion_filtros }} · pedida {{ $e->created_at->locale('es')->diffForHumans() }}
                                @if($e->estado === 'lista') · {{ $e->total }} {{ $e->total === 1 ? 'registro' : 'registros' }}@endif
                            </div>
                            @if($e->estado === 'fallida' && $e->error)
                                <div class="error"><x-icono nombre="info" clase="w-3.5 h-3.5" />{{ $e->error }}</div>
                            @endif
                        </div>

                        <div>
                            <span class="chip" style="background:{{ $fondo }}; color:{{ $color }};">
                                <x-icono :nombre="$icono" clase="w-3.5 h-3.5 {{ $e->estado === 'procesando' ? 'girando' : '' }}" />
                                {{ Exportacion::ESTADOS[$e->estado] ?? $e->estado }}
                            </span>
                            @if($e->estado === 'procesando' && $e->es_zip && $e->total)
                                <div class="barra"><div style="width: {{ $e->porcentaje }}%"></div></div>
                                <div class="detalle">{{ $e->procesados }} de {{ $e->total }} PDFs</div>
                            @endif
                        </div>

                        <div>
                            @if($e->estado === 'lista')
                                <a href="{{ route('exportaciones.descargar', $e) }}" class="btn" style="width:100%;">
                                    <x-icono nombre="descargas" /> Descargar
                                </a>
                                <div class="vence">Disponible hasta el {{ $e->expira_en?->locale('es')->isoFormat('D MMM') }}</div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="vacio">
                        <div class="vacio-icono"><x-icono nombre="bandeja" clase="w-7 h-7" /></div>
                        <p style="font-weight:700; color:var(--text);">Todavía no tienes exportaciones</p>
                        <p style="font-size:13px;">Cuando exportes desde Pases, Control de Ausencias o Vacaciones, aparecerán aquí.</p>
                    </div>
                @endforelse
            </div>

            <p class="nota">
                <x-icono nombre="info" clase="w-4 h-4" />
                <span>
                    Los ZIP con muchos PDFs se generan por partes y pueden tardar varios minutos. No necesitas quedarte en esta página:
                    te avisamos por correo cuando estén listos. Los archivos se borran solos a los {{ Exportacion::DIAS_GUARDADO }} días.
                </span>
            </p>
        </div>
    </div>

    @if($enProceso)
        <script>
            // Mientras haya algo generándose, la página se actualiza sola
            setTimeout(() => location.reload(), 15000);
        </script>
    @endif
</x-app-layout>
