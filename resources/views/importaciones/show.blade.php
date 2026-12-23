<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('importaciones.index') }}" style="color:#BBA4C0;" aria-label="Regresar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
            </a>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ $importacion->estado === 'aplicada' ? 'Empleados registrados' : 'Revisión del archivo' }}
            </h2>
        </div>
    </x-slot>

    @include('importaciones._estilos')

    @php
        $filas = collect($importacion->filas);
        $listas = $importacion->listas;
        $conError = $importacion->con_error;
        $conAviso = $importacion->con_aviso;
        $creados = collect($importacion->resumen['creados'] ?? []);
    @endphp

    <div class="py-10" style="background-image:url('{{ asset('images/background-pattern.png') }}'); min-height:calc(100vh - 64px);">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="alert alert-ok"><x-icono nombre="check_circulo" clase="w-5 h-5 flex-none" /> {{ session('success') }}</div>
            @endif
            @if (session('warning'))
                <div class="alert alert-warn"><x-icono nombre="alerta" clase="w-5 h-5 flex-none" /> {{ session('warning') }}</div>
            @endif

            <div class="imp-card" style="margin-bottom:20px;">
                <div class="imp-sec">
                    <p class="muted" style="margin:0 0 12px;">
                        {{ $importacion->archivo_original }} · subido por {{ $importacion->usuario?->name }} el {{ $importacion->created_at->format('d/m/Y H:i') }}
                    </p>

                    @if ($importacion->estado === 'aplicada')
                        <div class="resumen">
                            <div><strong style="color:var(--ok);">{{ $creados->count() }}</strong><span>empleados registrados</span></div>
                            <div><strong style="color:var(--rose);">{{ $conError }}</strong><span>renglones que no se registraron</span></div>
                            <div><strong style="color:#8a6a1f;">{{ $creados->count() }}</strong><span>esperan su foto oficial (Comunicación)</span></div>
                        </div>
                    @else
                        <div class="resumen">
                            <div><strong style="color:var(--ok);">{{ $listas }}</strong><span>listos para registrar</span></div>
                            <div><strong style="color:var(--rose);">{{ $conError }}</strong><span>con errores (se quedan fuera)</span></div>
                            <div><strong style="color:#8a6a1f;">{{ $conAviso }}</strong><span>con avisos para revisar</span></div>
                        </div>
                    @endif
                </div>

                {{-- Acciones --}}
                @if ($importacion->estado === 'revision' && $esDueno)
                    <div class="imp-sec" style="display:flex; flex-wrap:wrap; gap:12px; align-items:center; justify-content:space-between; background:var(--beige-light);">
                        <p style="margin:0; font-size:14px; color:var(--text);">
                            @if ($listas === 0)
                                Ningún renglón está listo. Corrige el archivo y vuelve a subirlo.
                            @elseif ($conError)
                                Se registrarán <strong>{{ $listas }}</strong>. Los {{ $conError }} con error se quedan fuera: corrígelos y súbelos en otro archivo.
                            @else
                                Todo está bien. Se registrarán <strong>{{ $listas }}</strong> empleados.
                            @endif
                        </p>
                        <div style="display:flex; gap:10px;">
                            <form method="POST" action="{{ route('importaciones.cancelar', $importacion) }}">
                                @csrf
                                <button type="submit" class="btn btn-ghost">Descartar</button>
                            </form>
                            <form method="POST" action="{{ route('importaciones.aplicar', $importacion) }}"
                                  onsubmit="this.querySelector('button').disabled = true; return confirm('Se registrarán {{ $listas }} empleados con una contraseña temporal. ¿Continuar?')">
                                @csrf
                                <button type="submit" class="btn btn-primary" @disabled($listas === 0)>
                                    <x-icono nombre="agregar" /> Registrar {{ $listas }} {{ $listas === 1 ? 'empleado' : 'empleados' }}
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                @if ($importacion->estado === 'aplicada' && $esDueno)
                    <div class="imp-sec" style="background:#fffbeb;">
                        @if ($importacion->tieneCredenciales() && ! $importacion->credenciales_expiran_en?->isPast())
                            <div style="display:flex; flex-wrap:wrap; gap:12px; align-items:center; justify-content:space-between;">
                                <div>
                                    <p class="imp-h" style="font-size:15px;">Contraseñas temporales</p>
                                    <p class="muted" style="margin:2px 0 0;">Entrégalas en persona. El archivo se borra solo el {{ $importacion->credenciales_expiran_en->format('d/m/Y \a \l\a\s H:i') }}.</p>
                                </div>
                                <div style="display:flex; gap:10px;">
                                    <a href="{{ route('importaciones.credenciales', $importacion) }}" class="btn btn-primary"><x-icono nombre="descargas" /> Descargar</a>
                                    <form method="POST" action="{{ route('importaciones.credenciales.borrar', $importacion) }}"
                                          onsubmit="return confirm('¿Ya las entregaste todas? Después ya no se podrán descargar.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-ghost">Ya las entregué: borrar</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <p class="muted" style="margin:0;">El archivo de contraseñas ya se borró. Si alguien no recibió la suya, usa «Restablecer contraseña» en su ficha de empleado.</p>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Renglones --}}
            <div class="imp-card">
                <div class="overflow-x-auto">
                    <table class="tabla">
                        <thead>
                            <tr>
                                <th>Fila</th>
                                <th>Empleado</th>
                                <th>Puesto</th>
                                <th>Departamento · Sede</th>
                                <th>Jefe</th>
                                <th>Ingreso</th>
                                <th>Resultado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($filas as $f)
                                @php
                                    $r = $f['registro'];
                                    $tieneError = ! empty($f['errores']);
                                    $creado = $creados->firstWhere('clave', $r['clave']);
                                @endphp
                                <tr class="{{ $tieneError ? 'err' : '' }}">
                                    <td class="muted">{{ $f['fila'] }}</td>
                                    <td>
                                        <strong>{{ $r['nombre'] ?: '—' }}</strong>
                                        <div class="muted">
                                            No. {{ $r['clave'] ?: $f['datos']['clave'] ?: '—' }}
                                            @if ($r['es_jefe']) · <span style="color:var(--brand); font-weight:600;">Jefe</span>@endif
                                            @if ($r['correo']) · {{ $r['correo'] }}@endif
                                        </div>
                                    </td>
                                    <td>{{ $r['puesto'] ?? $f['datos']['puesto'] }}</td>
                                    <td>
                                        {{ $r['departamento'] ?? $f['datos']['departamento'] }}
                                        <div class="muted">{{ $r['sede'] ?? $f['datos']['sede'] }}{{ $r['turno'] ? ' · ' . ucfirst($r['turno']) : '' }}</div>
                                    </td>
                                    <td>{{ $r['jefe'] ?? ($f['datos']['jefe'] ?: '—') }}</td>
                                    <td style="white-space:nowrap;">{{ $r['ingreso'] ? \Illuminate\Support\Carbon::parse($r['ingreso'])->format('d/m/Y') : ($f['datos']['ingreso'] ?: '—') }}</td>
                                    <td style="min-width:220px;">
                                        @if ($tieneError)
                                            <span class="chip chip-err"><x-icono nombre="alerta" clase="w-3.5 h-3.5" /> No se registra</span>
                                            @foreach ($f['errores'] as $e)
                                                <div class="nota nota-err">· {{ $e }}</div>
                                            @endforeach
                                        @elseif ($creado)
                                            <a href="{{ route('empleados.edit', $creado['id']) }}" class="chip chip-ok" style="text-decoration:none;"><x-icono nombre="check" clase="w-3.5 h-3.5" /> Registrado · ver ficha</a>
                                        @else
                                            <span class="chip chip-ok"><x-icono nombre="check" clase="w-3.5 h-3.5" /> Listo</span>
                                        @endif
                                        @foreach ($f['avisos'] as $a)
                                            <div class="nota nota-warn">· {{ $a }}</div>
                                        @endforeach
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($importacion->estado === 'revision')
                <p style="margin-top:16px; text-align:center;">
                    <a href="{{ route('importaciones.index') }}" style="color:var(--brand); font-weight:600; font-size:14px;">Subir otro archivo</a>
                </p>
            @endif
        </div>
    </div>
</x-app-layout>
