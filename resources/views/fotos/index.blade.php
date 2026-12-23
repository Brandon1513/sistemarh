<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="flex items-center gap-2 text-xl font-semibold leading-tight text-gray-800">
                <span style="color:#6A2C75; display:inline-flex;"><x-icono nombre="imagen" clase="w-5 h-5" /></span>
                Fotos oficiales
            </h2>
        </div>
    </x-slot>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">

    <style>
        :root { --brand:#6A2C75; --brand-dark:#541f5c; --brand-light:#f3eef5; --brand-mid:#BBA4C0; --gold:#D6A644; --gold-light:#EED39B; --gold-pale:#faf3e0; --rose:#AA4969; --beige-light:#f7f3ef; --border:#e6d9ed; --text:#2c1a30; --muted:#7a6682; --ok:#1b6b38; }
        .fo-bar { display:flex; flex-wrap:wrap; gap:12px; align-items:center; justify-content:space-between; margin-bottom:18px; }
        .fo-tabs { display:inline-flex; background:#fff; border:1px solid var(--border); border-radius:12px; padding:4px; }
        .fo-tab { padding:8px 16px; border-radius:9px; font-size:14px; font-weight:600; color:var(--muted); text-decoration:none; display:inline-flex; gap:8px; align-items:center; }
        .fo-tab.activo { background:var(--brand); color:#fff; }
        .fo-cuenta { font-size:12px; font-weight:800; padding:1px 8px; border-radius:20px; background:var(--brand-light); color:var(--brand); }
        .fo-tab.activo .fo-cuenta { background:rgba(255,255,255,.2); color:#fff; }
        .fo-filtros { display:flex; gap:8px; flex-wrap:wrap; }
        .fo-input { height:38px; padding:0 12px; border:1.5px solid var(--border); border-radius:9px; font-size:14px; background:#fff; color:var(--text); }
        .fo-input:focus { outline:none; border-color:var(--brand); box-shadow:0 0 0 3px rgba(106,44,117,.12); }
        .btn { display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:0 14px; height:38px; border-radius:9px; font-size:13.5px; font-weight:600; cursor:pointer; border:none; text-decoration:none; }
        .btn-primary { background:var(--brand); color:#fff; } .btn-primary:hover { background:var(--brand-dark); color:#fff; }
        .btn-outline { background:#fff; color:var(--brand); border:1.5px solid var(--border); } .btn-outline:hover { border-color:var(--brand); }
        .btn-link { background:none; color:var(--rose); font-size:12.5px; height:auto; padding:4px 0; }
        .fo-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(190px, 1fr)); gap:16px; }
        .fo-card { background:#fff; border:1px solid var(--border); border-radius:14px; overflow:hidden; display:flex; flex-direction:column; transition:box-shadow .15s, opacity .3s; }
        .fo-card:hover { box-shadow:0 6px 20px rgba(106,44,117,.10); }
        .fo-card.lista { border-color:#b3dfc3; }
        .fo-foto { aspect-ratio:4/5; background:var(--gold-pale); display:flex; align-items:center; justify-content:center; color:var(--gold); position:relative; }
        .fo-foto img { width:100%; height:100%; object-fit:cover; display:block; }
        .fo-check { position:absolute; top:8px; right:8px; background:var(--ok); color:#fff; border-radius:20px; font-size:11px; font-weight:700; padding:3px 9px; display:none; }
        .fo-card.lista .fo-check { display:inline-block; }
        .fo-nuevo { position:absolute; top:8px; left:8px; background:var(--gold); color:#fff; border-radius:20px; font-size:11px; font-weight:700; padding:3px 9px; }
        .fo-info { padding:12px 14px 14px; flex:1; display:flex; flex-direction:column; gap:2px; }
        .fo-nombre { font-size:14px; font-weight:700; color:var(--text); line-height:1.25; }
        .fo-sub { font-size:12px; color:var(--muted); }
        .fo-acciones { margin-top:10px; display:flex; flex-direction:column; gap:4px; }
        .fo-vacio { text-align:center; padding:60px 20px; color:var(--muted); background:#fff; border:1px solid var(--border); border-radius:14px; }
        .alert { padding:12px 16px; border-radius:10px; font-size:14px; margin-bottom:16px; background:#e8f5ee; color:var(--ok); border:1px solid #b3dfc3; }

        /* Recorte */
        .fo-modal { position:fixed; inset:0; background:rgba(44,26,48,.7); z-index:200; display:none; align-items:center; justify-content:center; padding:16px; }
        .fo-modal.abierto { display:flex; }
        .fo-dialogo { background:#fff; border-radius:16px; width:100%; max-width:560px; overflow:hidden; display:flex; flex-direction:column; max-height:94vh; }
        .fo-dialogo header { padding:16px 20px; border-bottom:1px solid var(--border); }
        .fo-dialogo h3 { margin:0; font-size:16px; font-weight:700; color:var(--text); }
        .fo-dialogo header p { margin:2px 0 0; font-size:12.5px; color:var(--muted); }
        .fo-area { background:#1f1323; height:min(60vh, 480px); }
        .fo-area img { display:block; max-width:100%; }
        .fo-herr { display:flex; gap:6px; justify-content:center; padding:10px; border-bottom:1px solid var(--border); }
        .fo-herr button { width:38px; height:38px; border-radius:9px; border:1.5px solid var(--border); background:#fff; color:var(--brand); cursor:pointer; display:flex; align-items:center; justify-content:center; }
        .fo-dialogo footer { padding:14px 20px; display:flex; gap:10px; justify-content:flex-end; align-items:center; }
        .fo-error { color:var(--rose); font-size:13px; margin-right:auto; }
    </style>

    <div class="py-10" style="background-image:url('{{ asset('images/background-pattern.png') }}'); min-height:calc(100vh - 64px);">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif

            <div class="fo-bar">
                <div class="fo-tabs">
                    <a href="{{ route('fotos.index', ['estado' => 'sin']) }}" class="fo-tab {{ $estado === 'sin' ? 'activo' : '' }}">
                        Sin foto <span class="fo-cuenta" id="cuenta-sin">{{ $sinFoto }}</span>
                    </a>
                    <a href="{{ route('fotos.index', ['estado' => 'con']) }}" class="fo-tab {{ $estado === 'con' ? 'activo' : '' }}">
                        Con foto <span class="fo-cuenta">{{ $conFoto }}</span>
                    </a>
                </div>

                <form method="GET" class="fo-filtros">
                    <input type="hidden" name="estado" value="{{ $estado }}">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nombre o número" class="fo-input" style="width:200px;">
                    <select name="departamento" class="fo-input" onchange="this.form.submit()">
                        <option value="">Todos los departamentos</option>
                        @foreach ($departamentos as $dep)
                            <option value="{{ $dep->id }}" @selected(request('departamento') == $dep->id)>{{ $dep->name }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-outline" type="submit">Buscar</button>
                </form>
            </div>

            <p style="font-size:13px; color:var(--muted); margin:-6px 0 16px;">
                La foto de credencial: de frente, con fondo claro. Se recorta a formato vertical y se usa en las felicitaciones de cumpleaños y aniversario. No es la foto de perfil que cada empleado pone en la app.
            </p>

            @if ($empleados->isEmpty())
                <div class="fo-vacio">
                    <div style="display:flex; justify-content:center; color:var(--ok); margin-bottom:8px;"><x-icono nombre="check_circulo" clase="w-10 h-10" /></div>
                    <p style="font-size:16px; font-weight:700; color:var(--text); margin:0;">
                        {{ $estado === 'sin' && ! request()->hasAny(['search', 'departamento']) ? 'Todos tienen su foto oficial' : 'No hay empleados con estos filtros' }}
                    </p>
                </div>
            @else
                <div class="fo-grid">
                    @foreach ($empleados as $e)
                        <div class="fo-card" id="card-{{ $e->id }}">
                            <div class="fo-foto" id="foto-{{ $e->id }}">
                                @if ($e->foto_oficial_url)
                                    <img src="{{ $e->foto_oficial_url }}" alt="{{ $e->name }}" loading="lazy">
                                @else
                                    <x-icono nombre="usuarios" clase="w-12 h-12" />
                                @endif
                                @if ($e->created_at && $e->created_at->gt(now()->subDays(30)) && ! $e->foto_oficial)
                                    <span class="fo-nuevo">Nuevo</span>
                                @endif
                                <span class="fo-check">Lista</span>
                            </div>
                            <div class="fo-info">
                                <span class="fo-nombre">{{ $e->name }}</span>
                                <span class="fo-sub">{{ $e->clave_empleado ? $e->clave_empleado . ' · ' : '' }}{{ $e->puesto_empleado }}</span>
                                <span class="fo-sub">{{ $e->departamento?->name }}</span>
                                <div class="fo-acciones">
                                    <label class="btn {{ $e->foto_oficial ? 'btn-outline' : 'btn-primary' }}" style="width:100%;">
                                        <x-icono nombre="imagen" />
                                        <span id="txt-{{ $e->id }}">{{ $e->foto_oficial ? 'Cambiar foto' : 'Subir foto' }}</span>
                                        <input type="file" accept="image/*" hidden
                                               data-id="{{ $e->id }}" data-nombre="{{ $e->name }}"
                                               data-url="{{ route('fotos.guardar', $e->id) }}"
                                               onchange="abrirRecorte(this)">
                                    </label>
                                    @if ($e->foto_oficial)
                                        <form method="POST" action="{{ route('fotos.quitar', $e->id) }}" onsubmit="return confirm('¿Quitar la foto oficial de {{ addslashes($e->name) }}?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-link">Quitar foto</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="margin-top:20px;">{{ $empleados->links() }}</div>
            @endif
        </div>
    </div>

    {{-- Recorte de la foto --}}
    <div class="fo-modal" id="modal" aria-modal="true" role="dialog">
        <div class="fo-dialogo">
            <header>
                <h3 id="modal-titulo">Recortar foto</h3>
                <p>Mueve y acerca la foto para que la cara quede centrada.</p>
            </header>
            <div class="fo-area"><img id="recorte-img" alt=""></div>
            <div class="fo-herr">
                <button type="button" onclick="cropper.zoom(0.1)" title="Acercar"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M21 21l-4.35-4.35M11 8v6M8 11h6M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg></button>
                <button type="button" onclick="cropper.zoom(-0.1)" title="Alejar"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M21 21l-4.35-4.35M8 11h6M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg></button>
                <button type="button" onclick="cropper.rotate(-90)" title="Girar a la izquierda"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h5M4.5 9A8 8 0 1112 20"/></svg></button>
                <button type="button" onclick="cropper.rotate(90)" title="Girar a la derecha"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 4v5h-5M19.5 9A8 8 0 1012 20"/></svg></button>
            </div>
            <footer>
                <span class="fo-error" id="modal-error"></span>
                <button type="button" class="btn btn-outline" onclick="cerrarRecorte()">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btn-guardar" onclick="guardarRecorte()">Guardar foto</button>
            </footer>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
    <script>
        let cropper = null;
        let actual = null; // { id, url, input }
        const modal = document.getElementById('modal');
        const imagen = document.getElementById('recorte-img');
        const error = document.getElementById('modal-error');
        const botonGuardar = document.getElementById('btn-guardar');
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '{{ csrf_token() }}';

        function abrirRecorte(input) {
            const archivo = input.files[0];
            if (!archivo) return;

            actual = { id: input.dataset.id, url: input.dataset.url, input };
            document.getElementById('modal-titulo').textContent = 'Foto de ' + input.dataset.nombre;
            error.textContent = '';
            botonGuardar.disabled = false;
            botonGuardar.textContent = 'Guardar foto';

            const lector = new FileReader();
            lector.onload = (e) => {
                imagen.src = e.target.result;
                modal.classList.add('abierto');
                cropper?.destroy();
                cropper = new Cropper(imagen, {
                    aspectRatio: 4 / 5,
                    viewMode: 1,
                    dragMode: 'move',
                    autoCropArea: 0.9,
                    background: false,
                });
            };
            lector.readAsDataURL(archivo);
        }

        function cerrarRecorte() {
            modal.classList.remove('abierto');
            cropper?.destroy();
            cropper = null;
            if (actual) actual.input.value = '';
            actual = null;
        }

        document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && modal.classList.contains('abierto')) cerrarRecorte(); });

        function guardarRecorte() {
            if (!cropper || !actual) return;
            botonGuardar.disabled = true;
            botonGuardar.textContent = 'Guardando…';
            error.textContent = '';

            cropper.getCroppedCanvas({ width: 960, height: 1200, fillColor: '#fff', imageSmoothingQuality: 'high' })
                .toBlob(async (blob) => {
                    const datos = new FormData();
                    datos.append('foto', blob, 'foto.jpg');

                    try {
                        const r = await fetch(actual.url, {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                            body: datos,
                        });
                        const json = await r.json().catch(() => ({}));
                        if (!r.ok) throw new Error(json.message || json.errors?.foto?.[0] || 'No se pudo guardar.');

                        // Actualiza la tarjeta sin recargar
                        const foto = document.getElementById('foto-' + actual.id);
                        foto.querySelector('img, svg')?.remove();
                        foto.querySelector('.fo-nuevo')?.remove();
                        const img = document.createElement('img');
                        img.src = json.url;
                        foto.prepend(img);
                        document.getElementById('card-' + actual.id).classList.add('lista');
                        document.getElementById('txt-' + actual.id).textContent = 'Cambiar foto';
                        document.getElementById('cuenta-sin').textContent = json.sinFoto;

                        cerrarRecorte();
                    } catch (e) {
                        error.textContent = e.message;
                        botonGuardar.disabled = false;
                        botonGuardar.textContent = 'Guardar foto';
                    }
                }, 'image/jpeg', 0.9);
        }
    </script>
</x-app-layout>
