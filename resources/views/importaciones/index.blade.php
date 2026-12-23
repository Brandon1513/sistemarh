<x-app-layout>
    <x-slot name="header">
        <h2 class="flex items-center gap-2 text-xl font-semibold leading-tight text-gray-800">
            <span style="color:#6A2C75; display:inline-flex;"><x-icono nombre="usuarios" clase="w-5 h-5" /></span>
            Alta de empleados
        </h2>
    </x-slot>

    @include('importaciones._estilos')

    <div class="py-10" style="background-image:url('{{ asset('images/background-pattern.png') }}'); min-height:calc(100vh - 64px);">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="alert alert-ok"><x-icono nombre="check_circulo" clase="w-5 h-5 flex-none" /> {{ session('success') }}</div>
            @endif

            <div class="imp-card">
                <div class="imp-sec imp-paso">
                    <span class="imp-num">1</span>
                    <div style="flex:1;">
                        <p class="imp-h">Descarga la plantilla</p>
                        <p class="imp-p">Trae las listas de departamentos y sedes de la intranet, y una hoja con instrucciones. Descárgala cada vez, para tener las listas al día.</p>
                        <a href="{{ route('importaciones.plantilla') }}" class="btn btn-outline">
                            <x-icono nombre="descargas" /> Descargar plantilla de Excel
                        </a>
                    </div>
                </div>

                <div class="imp-sec imp-paso">
                    <span class="imp-num">2</span>
                    <div style="flex:1;">
                        <p class="imp-h">Súbela llena</p>
                        <p class="imp-p">Primero verás cada renglón revisado. No se registra a nadie hasta que confirmes.</p>

                        <form method="POST" action="{{ route('importaciones.revisar') }}" enctype="multipart/form-data" x-data="{ nombre: '' }">
                            @csrf
                            <label class="drop" style="display:block;">
                                <input type="file" name="archivo" accept=".xlsx" required @change="nombre = $event.target.files[0]?.name ?? ''">
                                <div style="color:var(--brand-mid); display:flex; justify-content:center; margin-bottom:6px;">
                                    <x-icono nombre="bandeja" clase="w-8 h-8" />
                                </div>
                                <p style="margin:0; font-size:14px; color:var(--text);" x-show="!nombre"><strong style="color:var(--brand);">Elige el archivo</strong> o arrástralo aquí</p>
                                <p style="margin:0; font-size:14px; color:var(--brand); font-weight:700;" x-show="nombre" x-text="nombre"></p>
                                <p class="muted" style="margin:4px 0 0;">Solo .xlsx hecho con la plantilla</p>
                            </label>
                            @error('archivo')
                                <div class="alert alert-err" style="margin:12px 0 0;"><x-icono nombre="alerta" clase="w-5 h-5 flex-none" /> {{ $message }}</div>
                            @enderror
                            <div style="margin-top:14px; text-align:right;">
                                <button type="submit" class="btn btn-primary" :disabled="!nombre">
                                    <x-icono nombre="check" /> Revisar archivo
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="imp-sec imp-paso">
                    <span class="imp-num">3</span>
                    <div style="flex:1;">
                        <p class="imp-h">Entrega las contraseñas</p>
                        <p class="imp-p" style="margin-bottom:0;">Al confirmar se genera un archivo con la contraseña temporal de cada quien; se borra solo a las {{ \App\Models\ImportacionEmpleados::HORAS_CREDENCIALES }} horas. Al entrar por primera vez, cada empleado crea la suya.</p>
                    </div>
                </div>
            </div>

            @if ($importaciones->isNotEmpty())
                <div class="imp-card" style="margin-top:24px;">
                    <div class="imp-sec" style="padding-bottom:12px;">
                        <p class="imp-h">Archivos recientes</p>
                        <p class="muted" style="margin:2px 0 0;">Los que no se confirmaron o se descartaron se borran solos a los {{ \App\Console\Commands\LimpiarCredencialesEmpleados::DIAS_SIN_CONFIRMAR }} días. Los registrados se quedan como historial.</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="tabla">
                            <thead><tr><th>Fecha</th><th>Archivo</th><th>Subió</th><th>Estado</th><th></th></tr></thead>
                            <tbody>
                                @foreach ($importaciones as $imp)
                                    <tr>
                                        <td class="muted" style="white-space:nowrap;">{{ $imp->created_at->format('d/m/Y H:i') }}</td>
                                        <td>{{ $imp->archivo_original }}</td>
                                        <td>{{ $imp->usuario?->name }}</td>
                                        <td>
                                            @if ($imp->estado === 'aplicada')
                                                <span class="chip chip-ok">{{ count($imp->resumen['creados'] ?? []) }} registrados</span>
                                            @elseif ($imp->estado === 'cancelada')
                                                <span class="chip chip-gris">Descartado</span>
                                            @else
                                                <span class="chip chip-warn">Sin confirmar</span>
                                            @endif
                                        </td>
                                        <td style="text-align:right;"><a href="{{ route('importaciones.show', $imp) }}" style="color:var(--brand); font-weight:600;">Ver</a></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
