<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('empleados.index') }}" class="transition" style="color:#BBA4C0;"
                onmouseover="this.style.color='#6A2C75'" onmouseout="this.style.color='#BBA4C0'">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Registrar Usuario</h2>
        </div>
    </x-slot>

    <style>
        :root {
            --brand: #6A2C75;
            --brand-dark: #541f5c;
            --brand-light: #f3eef5;
            --brand-mid: #BBA4C0;
            --gold: #D6A644;
            --gold-light: #EED39B;
            --gold-pale: #faf3e0;
            --brown: #473524;
            --rose: #AA4969;
            --beige-light: #f7f3ef;
            --border: #e6d9ed;
            --text: #2c1a30;
            --muted: #7a6682;
            --error: #AA4969;
            --error-bg: #fce8ee;
        }

        .form-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(106, 44, 117, .08), 0 8px 28px rgba(106, 44, 117, .07);
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .form-section {
            padding: 28px 32px;
            border-bottom: 1px solid #f0e6f5;
        }

        .form-section:last-child {
            border-bottom: none;
        }

        .form-section-footer {
            padding: 20px 32px;
            background: var(--beige-light);
            border-top: 1.5px solid var(--border);
        }

        .section-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: var(--brand);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(to right, #e0c8e8, transparent);
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media(max-width:640px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .col-span-2 {
            grid-column: span 2;
        }

        @media(max-width:640px) {
            .col-span-2 {
                grid-column: span 1;
            }
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .field-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--brown);
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .field-label .req {
            color: var(--rose);
        }

        .field-label .opt {
            font-size: 11px;
            font-weight: 400;
            color: var(--muted);
            background: #f0e6f5;
            border-radius: 4px;
            padding: 1px 7px;
        }

        .field-input,
        .field-select {
            height: 42px;
            padding: 0 14px;
            border: 1.5px solid var(--border);
            border-radius: 9px;
            font-size: 14px;
            color: var(--text);
            background: #fff;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
            width: 100%;
        }

        .field-input:focus,
        .field-select:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(106, 44, 117, .12);
        }

        .field-input.err {
            border-color: var(--error);
            background: var(--error-bg);
        }

        .field-error {
            font-size: 12px;
            color: var(--error);
        }

        .field-hint {
            font-size: 12px;
            color: var(--muted);
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap .field-input {
            padding-right: 44px;
        }

        .eye-btn {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px;
            color: var(--muted);
            border-radius: 6px;
            transition: color .15s, background .15s;
            display: flex;
            align-items: center;
        }

        .eye-btn:hover {
            color: var(--brand);
            background: var(--brand-light);
        }

        /* Dropzone foto */
        .dropzone {
            border: 2px dashed var(--border);
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: border-color .2s, background .2s;
            position: relative;
        }

        .dropzone:hover {
            border-color: var(--brand);
            background: var(--brand-light);
        }

        .dropzone input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .dropzone-icon {
            font-size: 28px;
            margin-bottom: 6px;
        }

        .dropzone p {
            font-size: 13px;
            color: var(--muted);
            margin: 0;
        }

        .dropzone strong {
            color: var(--brand);
        }

        #preview-wrap {
            display: none;
            margin-top: 10px;
            align-items: center;
            gap: 12px;
        }

        #preview-img {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--brand-light);
        }

        /* Foto oficial */
        .oficial-row {
            display: flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
        }

        .oficial-preview {
            width: 84px;
            height: 104px;
            border-radius: 10px;
            object-fit: cover;
            border: 3px solid var(--gold-light);
            background: var(--gold-pale);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }

        img.oficial-preview {
            display: block;
        }

        .upload-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 16px;
            border: 1.5px dashed var(--border);
            border-radius: 9px;
            cursor: pointer;
            font-size: 13px;
            color: var(--muted);
            background: #f9f5fb;
            transition: all .15s;
            position: relative;
        }

        .upload-btn:hover {
            border-color: var(--brand);
            color: var(--brand);
            background: var(--brand-light);
        }

        .upload-btn input {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        /* Casilla de celebraciones */
        .check-card {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            border: 1.5px solid var(--border);
            border-radius: 9px;
            cursor: pointer;
        }

        .check-card input {
            width: 18px;
            height: 18px;
            margin-top: 2px;
            accent-color: var(--brand);
        }

        .check-card:has(input:checked) {
            border-color: var(--brand);
            background: var(--brand-light);
        }

        .check-card strong {
            font-size: 13.5px;
            color: var(--text);
        }

        /* Roles chips */
        .roles-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .role-chip {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 7px 14px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            cursor: pointer;
            transition: all .15s;
            user-select: none;
        }

        .role-chip input {
            display: none;
        }

        .role-chip:hover {
            border-color: var(--brand);
            background: var(--brand-light);
        }

        .role-chip.selected {
            border-color: var(--brand);
            background: var(--brand-light);
        }

        .chip-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            border: 2px solid var(--border);
            transition: all .15s;
        }

        .role-chip.selected .chip-dot {
            background: var(--brand);
            border-color: var(--brand);
        }

        .role-chip span {
            font-size: 13px;
            font-weight: 600;
            color: var(--brown);
        }

        /* Botones */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 0 22px;
            height: 42px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all .18s;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--brand);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--brand-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(106, 44, 117, .3);
            color: #fff;
        }

        .btn-ghost {
            background: transparent;
            color: var(--muted);
            border: 1.5px solid var(--border);
        }

        .btn-ghost:hover {
            border-color: var(--brand-mid);
            color: var(--brand);
        }
    </style>

    <div class="py-10"
        style="background-image:url('{{ asset('images/background-pattern.png') }}'); min-height:calc(100vh - 64px);">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="form-card">
                <form method="POST" action="{{ route('empleados.store') }}" enctype="multipart/form-data">
                    @csrf

                    {{-- Información Personal --}}
                    <div class="form-section">
                        <p class="section-title">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0M12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Información Personal
                        </p>
                        <div class="form-grid">
                            <div class="col-span-2 field">
                                <label class="field-label" for="name">Nombre Completo <span class="req">*</span></label>
                                <input id="name" name="name" type="text" value="{{ old('name') }}"
                                    class="field-input {{ $errors->has('name') ? 'err' : '' }}"
                                    placeholder="Ej. Juan García López" required autofocus>
                                @error('name')<span class="field-error"><svg class="inline w-3.5 h-3.5 -mt-0.5"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                    </svg> {{ $message }}</span>@enderror
                            </div>
                            <div class="col-span-2 field">
                                <label class="field-label">Foto de Perfil <span class="opt">Opcional</span></label>
                                <div class="dropzone" id="dropzone">
                                    <input type="file" id="foto_perfil" name="foto_perfil" accept="image/*"
                                        onchange="previewImg(event)">
                                    <div id="dz-content">
                                        <div class="dropzone-icon" style="color:var(--brand-mid);"><svg
                                                class="w-8 h-8 mx-auto" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z" />
                                            </svg></div>
                                        <p><strong>Haz clic para subir</strong> o arrastra una imagen aquí</p>
                                        <p style="margin-top:4px;font-size:12px;">PNG, JPG, WEBP hasta 2MB</p>
                                    </div>
                                </div>
                                <div id="preview-wrap">
                                    <img id="preview-img" src="" alt="Preview">
                                    <p style="font-size:12px;color:var(--muted);" id="preview-name"></p>
                                </div>
                                @error('foto_perfil')<span class="field-error"><svg class="inline w-3.5 h-3.5 -mt-0.5"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                    </svg> {{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>

                    {{-- Información Laboral --}}
                    <div class="form-section">
                        <p class="section-title">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Información Laboral
                        </p>
                        <div class="form-grid">
                            <div class="field">
                                <label class="field-label" for="clave_empleado">Número de empleado <span
                                        class="req">*</span></label>
                                <input id="clave_empleado" name="clave_empleado" type="text" inputmode="numeric"
                                    value="{{ old('clave_empleado') }}"
                                    class="field-input {{ $errors->has('clave_empleado') ? 'err' : '' }}"
                                    placeholder="Ej. 0042">
                                <span class="field-hint">Con este número inicia sesión. Solo dígitos.</span>
                                @error('clave_empleado')<span class="field-error"><svg
                                        class="inline w-3.5 h-3.5 -mt-0.5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                    </svg> {{ $message }}</span>@enderror
                            </div>
                            <div class="field">
                                <label class="field-label" for="fecha_ingreso">Fecha de Ingreso <span
                                        class="req">*</span></label>
                                <input id="fecha_ingreso" name="fecha_ingreso" type="date"
                                    value="{{ old('fecha_ingreso') }}"
                                    class="field-input {{ $errors->has('fecha_ingreso') ? 'err' : '' }}" required>
                                @error('fecha_ingreso')<span class="field-error"><svg class="inline w-3.5 h-3.5 -mt-0.5"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                    </svg> {{ $message }}</span>@enderror
                            </div>
                            <div class="col-span-2 field">
                                <label class="field-label" for="puesto_empleado">Puesto <span
                                        class="req">*</span></label>
                                <input id="puesto_empleado" name="puesto_empleado" type="text"
                                    value="{{ old('puesto_empleado') }}"
                                    class="field-input {{ $errors->has('puesto_empleado') ? 'err' : '' }}"
                                    placeholder="Ej. Desarrollador Frontend" required>
                                @error('puesto_empleado')<span class="field-error"><svg
                                        class="inline w-3.5 h-3.5 -mt-0.5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                    </svg> {{ $message }}</span>@enderror
                            </div>
                            <div class="field">
                                <label class="field-label" for="departamento_id">Departamento <span
                                        class="req">*</span></label>
                                <select name="departamento_id" id="departamento_id"
                                    class="field-select {{ $errors->has('departamento_id') ? 'err' : '' }}" required>
                                    <option value="" disabled selected>Seleccionar...</option>
                                    @foreach ($departamentos as $dep)
                                    <option value="{{ $dep->id }}" {{ old('departamento_id')==$dep->id ? 'selected' : ''
                                        }}>{{ $dep->name }}</option>
                                    @endforeach
                                </select>
                                @error('departamento_id')<span class="field-error"><svg
                                        class="inline w-3.5 h-3.5 -mt-0.5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                    </svg> {{ $message }}</span>@enderror
                            </div>
                            <div class="field">
                                <label class="field-label" for="supervisor_id">Jefe directo <span
                                        class="req">*</span></label>
                                <select name="supervisor_id" id="supervisor_id"
                                    class="field-select {{ $errors->has('supervisor_id') ? 'err' : '' }}" required>
                                    <option value="" disabled {{ old('supervisor_id') ? '' : 'selected' }}>
                                        Seleccionar...</option>
                                    @foreach ($supervisors as $supervisor)
                                    <option value="{{ $supervisor->id }}" {{ old('supervisor_id')==$supervisor->id ?
                                        'selected' : '' }}>{{ $supervisor->name }}</option>
                                    @endforeach
                                </select>
                                @error('supervisor_id')<span class="field-error"><svg class="inline w-3.5 h-3.5 -mt-0.5"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                    </svg> {{ $message }}</span>@enderror
                            </div>
                            <div class="field">
                                <label class="field-label" for="sede_id">Sede <span class="req">*</span></label>
                                <select name="sede_id" id="sede_id"
                                    class="field-select {{ $errors->has('sede_id') ? 'err' : '' }}" required>
                                    <option value="" disabled {{ old('sede_id') ? '' : 'selected' }}>Seleccionar...
                                    </option>
                                    @foreach ($sedes as $sede)
                                    <option value="{{ $sede->id }}" {{ old('sede_id')==$sede->id ? 'selected' : '' }}>{{
                                        $sede->nombre }}</option>
                                    @endforeach
                                </select>
                                @error('sede_id')<span class="field-error"><svg class="inline w-3.5 h-3.5 -mt-0.5"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                    </svg> {{ $message }}</span>@enderror
                            </div>
                            <div class="field">
                                <label class="field-label" for="turno">Turno <span class="opt">Opcional</span></label>
                                <select name="turno" id="turno"
                                    class="field-select {{ $errors->has('turno') ? 'err' : '' }}">
                                    <option value="">Sin turno</option>
                                    @foreach (\App\Models\User::TURNOS as $valor => $nombre)
                                    <option value="{{ $valor }}" {{ old('turno')===$valor ? 'selected' : '' }}>{{
                                        $nombre }}</option>
                                    @endforeach
                                </select>
                                @error('turno')<span class="field-error"><svg class="inline w-3.5 h-3.5 -mt-0.5"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                    </svg> {{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>

                    {{-- Celebraciones --}}
                    <div class="form-section">
                        <p class="section-title">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 0 1-3 0 2.704 2.704 0 0 0-3 0 2.704 2.704 0 0 1-3 0 2.704 2.704 0 0 0-3 0 2.704 2.704 0 0 1-3 0 2.701 2.701 0 0 0-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v7h18Zm-3-9v-2a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v2h12Z" />
                            </svg>
                            Celebraciones
                        </p>
                        <div class="form-grid">
                            <div class="col-span-2 field">
                                <label class="field-label" for="nombre_tarjeta">Nombre en tarjetas <span
                                        class="opt">Opcional</span></label>
                                <input id="nombre_tarjeta" name="nombre_tarjeta" type="text" maxlength="60"
                                    value="{{ old('nombre_tarjeta', $user->nombre_tarjeta) }}"
                                    placeholder="{{ \App\Services\Celebraciones\GeneradorTarjetas::nombreTarjeta($user) }}"
                                    class="field-input {{ $errors->has('nombre_tarjeta') ? 'err' : '' }}">
                                <span class="field-hint">Un nombre y un apellido, como saldrá en las tarjetas de
                                    cumpleaños y aniversario. Si lo dejas vacío, se usa el que aparece en gris.</span>
                                @error('nombre_tarjeta')<span class="field-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="field">
                                <label class="field-label" for="fecha_nacimiento">Fecha de nacimiento <span
                                        class="opt">Opcional</span></label>
                                <input id="fecha_nacimiento" name="fecha_nacimiento" type="date"
                                    value="{{ old('fecha_nacimiento') }}" max="{{ now()->subDay()->format('Y-m-d') }}"
                                    class="field-input {{ $errors->has('fecha_nacimiento') ? 'err' : '' }}">
                                <span class="field-hint">Solo se publica el día y el mes, nunca el año.</span>
                                @error('fecha_nacimiento')<span class="field-error"><svg
                                        class="inline w-3.5 h-3.5 -mt-0.5" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                    </svg> {{ $message }}</span>@enderror
                            </div>

                            <div class="field" style="justify-content:flex-end;">
                                <label class="check-card">
                                    <input type="hidden" name="incluir_celebraciones" value="0">
                                    <input type="checkbox" name="incluir_celebraciones" value="1" {{
                                        old('incluir_celebraciones', true) ? 'checked' : '' }}>
                                    <span><strong>Incluir en cumpleaños y aniversarios</strong><br>
                                        <span class="field-hint">Desmárcalo si la persona pidió que no se
                                            publiquen.</span></span>
                                </label>
                            </div>

                            <div class="col-span-2 field">
                                <label class="field-label">Foto oficial <span class="opt">Para las
                                        felicitaciones</span></label>
                                <div class="oficial-row">
                                    <div class="oficial-preview" id="oficial-preview" style="color:var(--gold);"><svg
                                            class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                        </svg></div>
                                    <div>
                                        <label class="upload-btn">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            Subir foto oficial
                                            <input type="file" name="foto_oficial"
                                                accept="image/jpeg,image/png,image/webp"
                                                onchange="previewOficial(event)">
                                        </label>
                                        <p class="field-hint" style="margin-top:6px;">La de credencial, de frente y con
                                            fondo claro. JPG, PNG o WEBP hasta 4 MB.<br>No es la foto de perfil que el
                                            empleado usa en la app.</p>
                                        <p id="oficial-fname" style="font-size:12px;color:var(--muted);margin-top:4px;">
                                        </p>
                                    </div>
                                </div>
                                @error('foto_oficial')<span class="field-error"><svg class="inline w-3.5 h-3.5 -mt-0.5"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                    </svg> {{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>

                    {{-- Acceso y Seguridad --}}
                    <div class="form-section">
                        <p class="section-title">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                            </svg>
                            Acceso y Seguridad
                        </p>
                        <div class="form-grid">
                            <div class="col-span-2 field">
                                <label class="field-label" for="email">Correo de la empresa <span
                                        class="opt">Opcional</span></label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}"
                                    class="field-input {{ $errors->has('email') ? 'err' : '' }}"
                                    placeholder="nombre@dasavena.com">
                                <span class="field-hint">Si no tiene correo @dasavena.com, déjalo vacío: entrará con su
                                    número de empleado y recibirá los avisos por la app.</span>
                                @error('email')<span class="field-error"><svg class="inline w-3.5 h-3.5 -mt-0.5"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                    </svg> {{ $message }}</span>@enderror
                            </div>
                            <div class="field">
                                <label class="field-label" for="password">Contraseña <span
                                        class="opt">Opcional</span></label>
                                <div class="input-wrap">
                                    <input id="password" name="password" type="password"
                                        class="field-input {{ $errors->has('password') ? 'err' : '' }}"
                                        placeholder="Mínimo 8 caracteres" autocomplete="new-password">
                                    <button type="button" class="eye-btn" onclick="togglePwd('password',this)">
                                        <svg id="eye-password" class="w-4 h-4" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                </div>
                                <span class="field-hint">Déjala vacía para generar una temporal. Al entrar por primera
                                    vez tendrá que cambiarla.</span>
                                @error('password')<span class="field-error"><svg class="inline w-3.5 h-3.5 -mt-0.5"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                                    </svg> {{ $message }}</span>@enderror
                            </div>
                            <div class="field">
                                <label class="field-label" for="password_confirmation">Confirmar contraseña</label>
                                <div class="input-wrap">
                                    <input id="password_confirmation" name="password_confirmation" type="password"
                                        class="field-input" placeholder="Repite la contraseña"
                                        autocomplete="new-password">
                                    <button type="button" class="eye-btn"
                                        onclick="togglePwd('password_confirmation',this)">
                                        <svg id="eye-password_confirmation" class="w-4 h-4" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Roles --}}
                    <div class="form-section">
                        <p class="section-title">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            Roles y Permisos
                        </p>
                        <div class="roles-grid">
                            @foreach ($roles as $role)
                            <label class="role-chip {{ in_array($role->name, old('roles', [])) ? 'selected' : '' }}">
                                <input type="checkbox" name="roles[]" value="{{ $role->name }}" {{ in_array($role->name,
                                old('roles', [])) ? 'checked' : '' }}
                                onchange="this.closest('.role-chip').classList.toggle('selected', this.checked)">
                                <span class="chip-dot"></span>
                                <span>{{ $role->name }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="form-section-footer">
                        <div style="display:flex; align-items:center; justify-content:flex-end; gap:12px;">
                            <a href="{{ route('empleados.index') }}" class="btn btn-ghost">Cancelar</a>
                            <button type="submit" class="btn btn-primary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                </svg>
                                Registrar Usuario
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePwd(id, btn) {
            const input = document.getElementById(id);
            const icon  = document.getElementById('eye-' + id);
            const show  = input.type === 'password';
            input.type  = show ? 'text' : 'password';
            icon.innerHTML = show
                ? `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>`
                : `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>`;
        }
        function previewImg(e) {
            const file = e.target.files[0];
            if (!file) return;
            document.getElementById('preview-img').src = URL.createObjectURL(file);
            document.getElementById('preview-name').textContent = file.name;
            document.getElementById('preview-wrap').style.display = 'flex';
            document.getElementById('dz-content').style.display = 'none';
        }
        // Vista previa de la foto oficial
        function previewOficial(e) {
            const file = e.target.files[0];
            if (!file) return;
            const actual = document.getElementById('oficial-preview');
            const img = document.createElement('img');
            img.id = 'oficial-preview';
            img.className = 'oficial-preview';
            img.src = URL.createObjectURL(file);
            actual.replaceWith(img);
            document.getElementById('oficial-fname').textContent = file.name;
        }
    </script>
</x-app-layout>