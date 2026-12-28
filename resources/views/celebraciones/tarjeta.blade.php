<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('comunicados.admin.index') }}" style="color:#BBA4C0;">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Tarjeta de cumpleaños o aniversario</h2>
        </div>
    </x-slot>

    <style>
        :root { --brand:#6A2C75; --brand-dark:#541f5c; --brand-light:#f3eef5; --brand-mid:#BBA4C0; --gold:#D6A644; --brown:#473524; --rose:#AA4969; --beige-light:#f7f3ef; --border:#e6d9ed; --text:#2c1a30; --muted:#7a6682; }
        .layout { display:grid; grid-template-columns:minmax(0,1fr) 420px; gap:20px; align-items:start; }
        @media(max-width:1000px){ .layout { grid-template-columns:minmax(0,1fr); } }
        .card { background:#fff; border-radius:16px; border:1px solid var(--border); box-shadow:0 1px 3px rgba(106,44,117,.08),0 8px 28px rgba(106,44,117,.07); }
        .card-body { padding:24px 26px; display:flex; flex-direction:column; gap:18px; }
        .card-title { font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:var(--brand); }
        .field { display:flex; flex-direction:column; gap:5px; }
        .field[hidden] { display:none; }
        .label { font-size:13px; font-weight:600; color:var(--brown); }
        .input, .select { width:100%; height:42px; border:1.5px solid var(--border); border-radius:9px; font-size:14px; color:var(--text); background:#fff; padding:0 14px; }
        .select[size] { height:auto; padding:6px; }
        .select option { padding:6px 8px; border-radius:6px; }
        .input:focus, .select:focus { border-color:var(--brand); outline:none; box-shadow:0 0 0 3px rgba(106,44,117,.12); }
        .hint { font-size:12px; color:var(--muted); }
        .opciones { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
        .opcion { display:flex; align-items:flex-start; gap:10px; padding:14px; border:1.5px solid var(--border); border-radius:12px; cursor:pointer; }
        .opcion input { width:18px; height:18px; margin-top:2px; accent-color:var(--brand); }
        .opcion:has(input:checked) { border-color:var(--brand); background:var(--brand-light); }
        .opcion strong { display:block; font-size:14px; color:var(--text); }
        .opcion span { font-size:12px; color:var(--muted); }
        .ficha { display:none; padding:12px 14px; border-radius:10px; background:var(--beige-light); font-size:13px; color:var(--text); line-height:1.6; }
        .ficha.show { display:block; }
        .ficha .aviso { color:#8a6a1f; font-weight:600; }
        .preview { position:sticky; top:80px; }
        .preview-img { width:100%; border-radius:12px; border:1px solid var(--border); background:var(--beige-light); min-height:300px; display:block; }
        .vacia { display:flex; align-items:center; justify-content:center; text-align:center; min-height:300px; border-radius:12px; border:1.5px dashed var(--border); color:var(--muted); font-size:13px; padding:20px; }
        .cargando { font-size:12px; color:var(--brand); font-weight:700; }
        .error { font-size:12.5px; color:var(--rose); font-weight:600; }
        .botones { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
        .btn { display:inline-flex; align-items:center; justify-content:center; gap:7px; height:44px; border-radius:9px; font-size:14px; font-weight:600; cursor:pointer; border:none; width:100%; }
        .btn:disabled { opacity:.45; cursor:not-allowed; }
        .btn-primary { background:var(--brand); color:#fff; }
        .btn-primary:hover:not(:disabled) { background:var(--brand-dark); }
        .btn-light { background:#fff; color:var(--brand); border:1.5px solid var(--border); }
        .btn-light:hover:not(:disabled) { background:var(--brand-light); }
    </style>

    <div class="py-10" style="background-image:url('{{ asset('images/background-pattern.png') }}'); min-height:calc(100vh - 64px);">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('tarjetas.descargar') }}" id="form-tarjeta">
                @csrf
                <div class="layout">
                    <div class="card">
                        <div class="card-body">
                            <p class="card-title">Tipo de tarjeta</p>
                            <div class="opciones">
                                <label class="opcion">
                                    <input type="radio" name="tipo" value="cumpleanos" checked>
                                    <div><strong>Cumpleaños</strong><span>¡Feliz cumpleaños, nombre!</span></div>
                                </label>
                                <label class="opcion">
                                    <input type="radio" name="tipo" value="aniversario">
                                    <div><strong>Aniversario</strong><span>Años cumplidos en Dasavena</span></div>
                                </label>
                            </div>

                            <p class="card-title" style="margin-top:6px;">Persona</p>
                            <div class="field">
                                <input type="search" id="buscar" class="input" placeholder="Busca por nombre o número de empleado" autocomplete="off">
                                <select id="empleado_id" name="empleado_id" class="select" size="8" required></select>
                                <span class="hint" id="contador"></span>
                            </div>

                            <div class="ficha" id="ficha"></div>

                            <div class="field" id="campo-nombre" hidden>
                                <label class="label" for="nombre">Nombre en la tarjeta</label>
                                <input type="text" id="nombre" name="nombre" class="input" maxlength="60" placeholder="Un nombre y un apellido">
                                <span class="hint" id="nombre-hint">Un nombre y un apellido. Corrígelo si salió al revés.</span>
                                <label style="display:flex; align-items:center; gap:8px; font-size:13px; color:var(--text); margin-top:4px;">
                                    <input type="checkbox" name="guardar" value="1" checked style="accent-color:var(--brand);">
                                    Guardar este nombre para las tarjetas automáticas
                                </label>
                            </div>

                            <div class="field" id="campo-fecha" hidden>
                                <label class="label" for="fecha">Aniversario a la fecha</label>
                                <input type="date" id="fecha" name="fecha" class="input">
                                <span class="hint">Déjalo vacío para usar su aniversario de este año.</span>
                            </div>

                            <span class="hint">
                                La tarjeta no se publica ni se guarda en la intranet: solo se descarga para enviarla por WhatsApp.
                                Los cumpleaños y aniversarios del día se publican solos cuando están activas las celebraciones.
                            </span>
                        </div>
                    </div>

                    <div class="card preview">
                        <div class="card-body">
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <p class="card-title">Vista previa</p>
                                <span class="cargando" id="cargando" hidden>Generando…</span>
                            </div>
                            <div class="vacia" id="vacia">Elige a una persona para ver su tarjeta.</div>
                            <img id="vista" class="preview-img" alt="Vista previa de la tarjeta" hidden>
                            <span class="error" id="error" hidden></span>
                            <div class="botones">
                                <button type="submit" class="btn btn-primary" id="btn-descargar" disabled>
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    Descargar
                                </button>
                                <button type="button" class="btn btn-light" id="btn-copiar" disabled>
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                    <span id="txt-copiar">Copiar imagen</span>
                                </button>
                            </div>
                            <span class="hint">"Copiar imagen" sirve para pegarla directo en WhatsApp Web con Ctrl+V.</span>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        (() => {
            const empleados = @json($empleados);
            const form   = document.getElementById('form-tarjeta');
            const $      = id => document.getElementById(id);
            const token  = form.querySelector('input[name=_token]').value;
            const tipo   = () => form.querySelector('input[name=tipo]:checked').value;
            let ultimaUrl = null, ultimoBlob = null, espera = null;

            // Lista con buscador (300 personas caben bien en un select)
            function pintarLista() {
                const q = $('buscar').value.trim().toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
                const elegido = $('empleado_id').value;
                const lista = empleados.filter(e => {
                    if (!q) return true;
                    const texto = (e.nombre + ' ' + (e.clave ?? '')).toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
                    return texto.includes(q);
                });
                $('empleado_id').innerHTML = lista.map(e =>
                    `<option value="${e.id}" ${String(e.id) === elegido ? 'selected' : ''}>${e.nombre}${e.clave ? ' (' + e.clave + ')' : ''}</option>`
                ).join('');
                $('contador').textContent = `${lista.length} de ${empleados.length} personas`;
            }

            function pintarFicha() {
                const e = empleados.find(x => String(x.id) === $('empleado_id').value);
                if (!e) { $('ficha').classList.remove('show'); $('campo-nombre').hidden = true; return; }
                const filas = [
                    `<strong>${e.nombre}</strong>${e.puesto ? ' · ' + e.puesto : ''}`,
                    `Cumpleaños: ${e.nacimiento ?? 'sin fecha'} · Ingreso: ${e.ingreso ?? 'sin fecha'}`,
                ];
                if (!e.foto) filas.push('<span class="aviso">No tiene foto oficial: la tarjeta sale con sus iniciales.</span>');
                $('ficha').innerHTML = filas.join('<br>');
                $('ficha').classList.add('show');
            }

            function listo(ok) {
                $('btn-descargar').disabled = !ok;
                $('btn-copiar').disabled = !ok || !window.ClipboardItem;
            }

            function actualizar() {
                $('campo-fecha').hidden = tipo() !== 'aniversario';
                pintarFicha();
                clearTimeout(espera);
                if (!$('empleado_id').value) { listo(false); return; }

                espera = setTimeout(async () => {
                    $('cargando').hidden = false;
                    $('error').hidden = true;
                    try {
                        const r = await fetch(@json(route('tarjetas.vista-previa')), {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                            body: new FormData(form),
                        });
                        if (!r.ok) {
                            const j = await r.json().catch(() => null);
                            $('error').textContent = j?.errors ? Object.values(j.errors).flat()[0] : 'No se pudo generar la tarjeta.';
                            $('error').hidden = false;
                            listo(false);
                            return;
                        }
                        ultimoBlob = await r.blob();
                        if (ultimaUrl) URL.revokeObjectURL(ultimaUrl);
                        ultimaUrl = URL.createObjectURL(ultimoBlob);
                        $('vista').src = ultimaUrl;
                        $('vista').hidden = false;
                        $('vacia').hidden = true;
                        listo(true);
                    } finally {
                        $('cargando').hidden = true;
                    }
                }, 400);
            }

            $('btn-copiar').addEventListener('click', async () => {
                try {
                    await navigator.clipboard.write([new ClipboardItem({ 'image/png': ultimoBlob })]);
                    $('txt-copiar').textContent = '¡Copiada!';
                } catch {
                    $('txt-copiar').textContent = 'No se pudo copiar';
                }
                setTimeout(() => $('txt-copiar').textContent = 'Copiar imagen', 2000);
            });

            // Al elegir a alguien, se propone su nombre para la tarjeta
            function elegir() {
                const e = empleados.find(x => String(x.id) === $('empleado_id').value);
                if (e) {
                    $('nombre').value = e.tarjeta;
                    $('campo-nombre').hidden = false;
                    $('nombre-hint').textContent = e.definido
                        ? 'Este nombre ya está guardado para sus tarjetas.'
                        : 'Lo propone la intranet a partir del nombre completo. Corrígelo si salió al revés.';
                }
                actualizar();
            }

            $('buscar').addEventListener('input', pintarLista);
            $('empleado_id').addEventListener('change', elegir);
            $('nombre').addEventListener('input', actualizar);
            form.addEventListener('change', e => { if (!['empleado_id', 'nombre'].includes(e.target.id) && e.target.name !== 'guardar') actualizar(); });

            pintarLista();
        })();
    </script>
</x-app-layout>
