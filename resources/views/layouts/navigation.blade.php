@php
    // Íconos de línea (Heroicons, 24×24). Se pintan del color del texto que los rodea.
    $trazos = [
        'inicio'         => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
        'comunicados'    => 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z',
        'usuarios'       => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
        'calendario'     => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
        'inhabiles'      => 'M8 7V3m8 4V3M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2zM10 12l4 4m0-4l-4 4',
        'grupos'         => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z',
        'entrada_salida' => 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4',
        'ausencias'      => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01',
        'vacaciones'     => 'M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z',
        'carpeta'        => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z',
        'agregar'        => 'M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        'descargas'      => 'M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4',
        'noticias'       => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z',
        'imagen'         => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z',
        'ajustes'        => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z',
        'salir'          => 'M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1',
    ];
    // Fotos oficiales: quién puede subirlas y cuántas faltan
    $puedeFotos = Auth::check() && Auth::user()->hasAnyRole(['administrador', 'fotos_oficiales']);
    $sinFotoOficial = $puedeFotos
        ? \App\Models\User::where('incluir_celebraciones', true)->whereNull('foto_oficial')->count()
        : 0;

    $icono = fn (string $nombre, string $clase = 'w-4 h-4') =>
        '<svg class="' . $clase . '" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">'
        . '<path stroke-linecap="round" stroke-linejoin="round" d="' . ($trazos[$nombre] ?? '') . '"/></svg>';
@endphp

<nav x-data="{ open: false, activeDropdown: null }"
     @click.away="activeDropdown = null"
     class="nav-root">

    <style>
        :root {
            --brand:       #6A2C75;
            --brand-dark:  #541f5c;
            --brand-deep:  #3d1545;
            --brand-light: #f3eef5;
            --brand-mid:   #BBA4C0;
            --gold:        #D6A644;
            --gold-light:  #EED39B;
            --brown:       #473524;
            --rose:        #AA4969;
            --text-nav:    rgba(255,255,255,.92);
            --text-muted:  rgba(255,255,255,.6);
        }

        /* ── Base ── */
        .nav-root {
            background: var(--brand);
            border-bottom: 1px solid rgba(255,255,255,.08);
            position: sticky; top: 0; z-index: 50;
            box-shadow: 0 2px 12px rgba(61,21,69,.35);
        }

        .nav-inner {
            max-width: 80rem; margin: 0 auto;
            padding: 0 1.5rem;
            display: flex; align-items: center; justify-content: space-between;
            height: 60px;
        }

        /* ── Logo ── */
        .nav-logo {
            display: flex; align-items: center; gap: 10px;
            text-decoration: none; flex-shrink: 0;
        }
        .nav-logo-text {
            font-size: 13px; font-weight: 700; letter-spacing: .08em;
            text-transform: uppercase; color: var(--gold-light);
            display: none;
        }
        @media(min-width:640px){ .nav-logo-text { display: block; } }

        /* ── Centro: links de navegación ── */
        .nav-links {
            display: none; align-items: center; gap: 2px;
        }
        @media(min-width:640px){ .nav-links { display: flex; } }

        /* Link simple */
        .nav-link {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 6px 12px; border-radius: 8px;
            font-size: 13.5px; font-weight: 500;
            color: var(--text-nav); text-decoration: none;
            transition: background .15s, color .15s;
            position: relative;
        }
        .nav-link:hover { background: rgba(255,255,255,.1); }
        .nav-link.active {
            background: rgba(255,255,255,.15);
            font-weight: 700;
        }
        .nav-link.active::after {
            content: '';
            position: absolute; bottom: -2px; left: 12px; right: 12px;
            height: 2px; border-radius: 2px;
            background: var(--gold);
        }

        /* ── Dropdown ── */
        .nav-dropdown { position: relative; }

        .nav-dropdown-trigger {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 6px 12px; border-radius: 8px;
            font-size: 13.5px; font-weight: 500;
            color: var(--text-nav); background: transparent;
            border: none; cursor: pointer;
            transition: background .15s;
        }
        .nav-dropdown-trigger:hover { background: rgba(255,255,255,.1); }
        .nav-dropdown-trigger.open  { background: rgba(255,255,255,.15); }

        .nav-dropdown-trigger svg {
            width: 14px; height: 14px; flex-shrink: 0;
            transition: transform .2s;
            color: var(--text-muted);
        }
        .nav-dropdown-trigger.open svg { transform: rotate(180deg); }

        /* Chip de sección (ícono + label) */
        .nav-section-icon {
            width: 22px; height: 22px; border-radius: 6px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .icon-admin    { background: rgba(214,166,68,.25); color: var(--gold-light); }
        .icon-sol      { background: rgba(187,164,192,.2); color: var(--brand-mid); }
        .icon-rh       { background: rgba(170,73,105,.25); color: #f0a0b8; }
        .icon-media    { background: rgba(255,255,255,.12); color: rgba(255,255,255,.8); }

        /* Panel desplegable */
        .nav-dropdown-panel {
            position: absolute; top: calc(100% + 8px); left: 0;
            min-width: 220px;
            background: #fff;
            border: 1px solid rgba(106,44,117,.12);
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(61,21,69,.2), 0 2px 8px rgba(0,0,0,.08);
            padding: 6px;
            opacity: 0; pointer-events: none; transform: translateY(-6px);
            transition: opacity .15s, transform .15s;
            z-index: 100;
        }
        .nav-dropdown-panel.show {
            opacity: 1; pointer-events: auto; transform: translateY(0);
        }

        /* Header del panel */
        .panel-header {
            padding: 8px 12px 6px;
            font-size: 10px; font-weight: 700; letter-spacing: .08em;
            text-transform: uppercase; color: var(--brand-mid);
            border-bottom: 1px solid #f0e6f5; margin-bottom: 4px;
        }

        /* Item dentro del panel */
        .panel-item {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 8px;
            font-size: 13.5px; font-weight: 500; color: #2c1a30;
            text-decoration: none;
            transition: background .12s, color .12s;
        }
        .panel-item:hover { background: var(--brand-light); color: var(--brand); }
        .panel-item.active { background: var(--brand-light); color: var(--brand); font-weight: 700; }

        .panel-item-icon {
            width: 28px; height: 28px; border-radius: 7px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; font-size: 14px;
        }

        .panel-divider { height: 1px; background: #f0e6f5; margin: 4px 0; }

        /* ── Derecha: perfil ── */
        .nav-right {
            display: none; align-items: center; gap: 8px;
        }
        @media(min-width:640px){ .nav-right { display: flex; } }

        .nav-profile-btn {
            display: flex; align-items: center; gap: 8px;
            padding: 4px 10px 4px 4px; border-radius: 24px;
            background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.15);
            cursor: pointer; transition: background .15s; color: #fff;
            font-size: 13.5px; font-weight: 500;
        }
        .nav-profile-btn:hover { background: rgba(255,255,255,.18); }

        .nav-avatar {
            width: 30px; height: 30px; border-radius: 50%;
            background: var(--gold); color: var(--brown);
            display: flex; align-items: center; justify-content: center;
            font-size: 12px; font-weight: 800; flex-shrink: 0;
            overflow: hidden;
        }
        .nav-avatar img { width: 100%; height: 100%; object-fit: cover; }

        /* Panel perfil */
        .profile-panel {
            min-width: 200px; right: 0; left: auto;
        }
        .profile-header {
            padding: 12px 14px;
            border-bottom: 1px solid #f0e6f5; margin-bottom: 4px;
        }
        .profile-name  { font-size: 13px; font-weight: 700; color: #2c1a30; }
        .profile-email { font-size: 12px; color: #7a6682; margin-top: 1px; }

        .panel-item-danger { color: var(--rose); }
        .panel-item-danger:hover { background: #fce8ee; color: var(--rose); }

        /* ── Hamburger ── */
        .nav-hamburger {
            display: flex; align-items: center;
            background: transparent; border: none; cursor: pointer;
            color: #fff; padding: 6px; border-radius: 8px;
            transition: background .15s;
        }
        .nav-hamburger:hover { background: rgba(255,255,255,.1); }
        @media(min-width:640px){ .nav-hamburger { display: none; } }

        /* ── Mobile panel ── */
        .nav-mobile {
            background: var(--brand-deep);
            border-top: 1px solid rgba(255,255,255,.08);
            padding: 12px 16px 20px;
        }

        .mob-section { margin-bottom: 4px; }
        .mob-section-label {
            font-size: 10px; font-weight: 700; letter-spacing: .1em;
            text-transform: uppercase; color: var(--text-muted);
            padding: 10px 12px 4px;
        }
        .mob-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 9px;
            font-size: 14px; font-weight: 500; color: var(--text-nav);
            text-decoration: none; transition: background .12s;
        }
        .mob-link:hover, .mob-link.active { background: rgba(255,255,255,.1); }
        .mob-link .mob-icon {
            width: 22px; display: flex; align-items: center; justify-content: center;
            color: var(--gold-light); flex-shrink: 0;
        }
        .mob-divider { height: 1px; background: rgba(255,255,255,.08); margin: 8px 0; }

        .mob-user {
            display: flex; align-items: center; gap: 10px;
            padding: 12px; background: rgba(255,255,255,.07);
            border-radius: 10px; margin-bottom: 10px;
        }
        .mob-user-name  { font-size: 13px; font-weight: 700; color: #fff; }
        .mob-user-email { font-size: 12px; color: var(--text-muted); }
    </style>

    <div class="nav-inner">

        {{-- ── Logo ── --}}
        <a href="{{ route('dashboard') }}" class="nav-logo">
            <x-application-logo class="block w-auto h-8 fill-current" style="color:white;" />
            <span class="nav-logo-text">Intranet</span>
        </a>

        {{-- ── Links centrales (desktop) ── --}}
        @if(Auth::check())
        <div class="nav-links">

            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>

            {{-- Comunicados (marketing y RH) --}}
            @if(Auth::user()->hasAnyRole(['marketing', 'recursos_humanos', 'administrador']))
                <a href="{{ route('comunicados.admin.index') }}"
                   class="nav-link {{ request()->routeIs('comunicados.admin.*') ? 'active' : '' }}">
                    {!! $icono('comunicados', 'w-3.5 h-3.5') !!}
                    Comunicados
                    @php $pendientesRevision = \App\Models\Comunicado::where('estado', 'en_revision')->where('revisor_id', auth()->id())->count(); @endphp
@if($pendientesRevision)
    <span style="background:#D6A644; color:#473524; font-size:11px; font-weight:800; padding:1px 7px; border-radius:20px;">{{ $pendientesRevision }}</span>
@endif
                </a>
            @endif

            {{-- Administración --}}
            @if(Auth::user()->hasAnyRole(['administrador','recursos_humanos','nomina']) || $puedeFotos)
                <div class="nav-dropdown">
                    <button class="nav-dropdown-trigger {{ request()->routeIs('empleados.*', 'importaciones.*', 'fotos.*', 'periodos.*', 'dias_inhabiles.*', 'grupos.*') ? 'open' : '' }}"
                        @click="activeDropdown = activeDropdown === 'admin' ? null : 'admin'"
                        :class="{ 'open': activeDropdown === 'admin' }">
                        <div class="nav-section-icon icon-admin">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        Administración
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="nav-dropdown-panel" :class="{ 'show': activeDropdown === 'admin' }">
                        <div class="panel-header">Gestión</div>
                        @if(Auth::user()->hasAnyRole(['administrador','nomina']))
                            <a href="{{ route('empleados.index') }}" class="panel-item {{ request()->routeIs('empleados.*') ? 'active' : '' }}">
                                <div class="panel-item-icon" style="background:#f3eef5; color:#6A2C75;">{!! $icono('usuarios') !!}</div>
                                Empleados
                            </a>
                            <a href="{{ route('importaciones.index') }}" class="panel-item {{ request()->routeIs('importaciones.*') ? 'active' : '' }}">
                                <div class="panel-item-icon" style="background:#e8f5ee; color:#1b6b38;">{!! $icono('agregar') !!}</div>
                                Alta de empleados (Excel)
                            </a>
                            @unless(Auth::user()->hasAnyRole(['administrador','recursos_humanos']))
                                <a href="{{ route('exportaciones.index') }}" class="panel-item {{ request()->routeIs('exportaciones.*') ? 'active' : '' }}">
                                    <div class="panel-item-icon" style="background:#f3eef5; color:#6A2C75;">{!! $icono('descargas') !!}</div>
                                    Mis exportaciones
                                </a>
                            @endunless
                        @endif
                        @if($puedeFotos)
                            <a href="{{ route('fotos.index') }}" class="panel-item {{ request()->routeIs('fotos.*') ? 'active' : '' }}">
                                <div class="panel-item-icon" style="background:#faf3e0; color:#8a6a1f;">{!! $icono('imagen') !!}</div>
                                Fotos oficiales
                                @if($sinFotoOficial)
                                    <span style="margin-left:auto; background:#D6A644; color:#473524; font-size:11px; font-weight:800; padding:1px 7px; border-radius:20px;">{{ $sinFotoOficial }}</span>
                                @endif
                            </a>
                        @endif
                        @if(Auth::user()->hasAnyRole(['administrador','recursos_humanos']))
                            @if(Auth::user()->hasAnyRole(['administrador','nomina']) || $puedeFotos)<div class="panel-divider"></div>@endif
                            <a href="{{ route('periodos.index') }}" class="panel-item {{ request()->routeIs('periodos.*') ? 'active' : '' }}">
                                <div class="panel-item-icon" style="background:#faf3e0; color:#8a6a1f;">{!! $icono('calendario') !!}</div>
                                Gestionar Períodos
                            </a>
                            <a href="{{ route('dias_inhabiles.index') }}" class="panel-item {{ request()->routeIs('dias_inhabiles.*') ? 'active' : '' }}">
                                <div class="panel-item-icon" style="background:#fce8ee; color:#AA4969;">{!! $icono('inhabiles') !!}</div>
                                Días Inhábiles
                            </a>
                            <a href="{{ route('grupos.index') }}" class="panel-item {{ request()->routeIs('grupos.*') ? 'active' : '' }}">
                                <div class="panel-item-icon" style="background:#e0eaff; color:#2b4c9b;">{!! $icono('grupos') !!}</div>
                                Grupos
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Solicitudes --}}
            <div class="nav-dropdown">
                <button class="nav-dropdown-trigger"
                    @click="activeDropdown = activeDropdown === 'sol' ? null : 'sol'"
                    :class="{ 'open': activeDropdown === 'sol' }">
                    <div class="nav-section-icon icon-sol">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    Solicitudes
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="nav-dropdown-panel" :class="{ 'show': activeDropdown === 'sol' }">
                    <div class="panel-header">Mis solicitudes</div>
                    <a href="{{ route('permissions.index') }}" class="panel-item {{ request()->routeIs('permissions.*') ? 'active' : '' }}">
                        <div class="panel-item-icon" style="background:#e0eaff; color:#2b4c9b;">{!! $icono('entrada_salida') !!}</div>
                        Pase de Salida
                    </a>
                    <a href="{{ route('permisos.index') }}" class="panel-item {{ request()->routeIs('permisos.*') ? 'active' : '' }}">
                        <div class="panel-item-icon" style="background:#faf3e0; color:#8a6a1f;">{!! $icono('ausencias') !!}</div>
                        Control de Ausencias
                    </a>
                    <a href="{{ route('vacaciones.index') }}" class="panel-item {{ request()->routeIs('vacaciones.*') ? 'active' : '' }}">
                        <div class="panel-item-icon" style="background:#e8f5ee; color:#1b6b38;">{!! $icono('vacaciones') !!}</div>
                        Vacaciones
                    </a>
                </div>
            </div>

            {{-- RH --}}
            @if(Auth::user()->hasAnyRole(['recursos_humanos', 'administrador']))
                <div class="nav-dropdown">
                    <button class="nav-dropdown-trigger"
                        @click="activeDropdown = activeDropdown === 'rh' ? null : 'rh'"
                        :class="{ 'open': activeDropdown === 'rh' }">
                        <div class="nav-section-icon icon-rh">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        RH
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="nav-dropdown-panel" :class="{ 'show': activeDropdown === 'rh' }">
                        <div class="panel-header">Recursos Humanos</div>
                        <a href="{{ route('rh.index') }}" class="panel-item {{ request()->routeIs('rh.index') ? 'active' : '' }}">
                            <div class="panel-item-icon" style="background:#fce8ee; color:#AA4969;">{!! $icono('carpeta') !!}</div>
                            Permisos RH
                        </a>
                        <a href="{{ route('solicitudes_permisos.index') }}" class="panel-item {{ request()->routeIs('solicitudes_permisos.*') ? 'active' : '' }}">
                            <div class="panel-item-icon" style="background:#faf3e0; color:#8a6a1f;">{!! $icono('ausencias') !!}</div>
                            Control de Ausencias
                        </a>
                        <a href="{{ route('solicitudes_vacaciones.index') }}" class="panel-item {{ request()->routeIs('solicitudes_vacaciones.*') ? 'active' : '' }}">
                            <div class="panel-item-icon" style="background:#e8f5ee; color:#1b6b38;">{!! $icono('vacaciones') !!}</div>
                            Control de Vacaciones
                        </a>
                        <a href="{{ route('vacaciones.espontanea.create') }}" class="panel-item {{ request()->routeIs('vacaciones.espontanea.*') ? 'active' : '' }}">
                            <div class="panel-item-icon" style="background:#faf3e0; color:#8a6a1f;">{!! $icono('agregar') !!}</div>
                            Registrar Vacación Espontánea
                        </a>
                        <div class="panel-divider"></div>
                        <a href="{{ route('exportaciones.index') }}" class="panel-item {{ request()->routeIs('exportaciones.*') ? 'active' : '' }}">
                            <div class="panel-item-icon" style="background:#f3eef5; color:#6A2C75;">{!! $icono('descargas') !!}</div>
                            Mis exportaciones
                        </a>
                    </div>
                </div>
            @endif

            {{-- Multimedia --}}
            @if(Auth::user()->hasAnyRole(['marketing','administrador']))
                <div class="nav-dropdown">
                    <button class="nav-dropdown-trigger"
                        @click="activeDropdown = activeDropdown === 'media' ? null : 'media'"
                        :class="{ 'open': activeDropdown === 'media' }">
                        <div class="nav-section-icon icon-media">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        Multimedia
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="nav-dropdown-panel" :class="{ 'show': activeDropdown === 'media' }">
                        <div class="panel-header">Contenido</div>
                        <a href="{{ route('carrusel.index') }}" class="panel-item {{ request()->routeIs('carrusel.*') ? 'active' : '' }}">
                            <div class="panel-item-icon" style="background:#f3eef5; color:#6A2C75;">{!! $icono('imagen') !!}</div>
                            Carrusel
                        </a>
                    </div>
                </div>
            @endif

        </div>

        {{-- ── Perfil derecha (desktop) ── --}}
        <div class="nav-right">
            <div class="nav-dropdown">
                <button class="nav-profile-btn"
                    @click="activeDropdown = activeDropdown === 'profile' ? null : 'profile'">
                    <div class="nav-avatar">
                        @if(Auth::user()->foto_perfil)
                            <img src="{{ asset('storage/' . Auth::user()->foto_perfil) }}" alt="">
                        @else
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        @endif
                    </div>
                    <span>{{ Str::limit(Auth::user()->name, 18) }}</span>
                    <svg style="width:13px;height:13px;color:rgba(255,255,255,.5);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div class="nav-dropdown-panel profile-panel" :class="{ 'show': activeDropdown === 'profile' }">
                    <div class="profile-header">
                        <p class="profile-name">{{ Auth::user()->name }}</p>
                        <p class="profile-email">{{ Auth::user()->email }}</p>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="panel-item">
                        <div class="panel-item-icon" style="background:#f3eef5; color:#6A2C75;">{!! $icono('ajustes') !!}</div>
                        Mi Perfil
                    </a>
                    <div class="panel-divider"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="panel-item panel-item-danger" style="width:100%; text-align:left; background:none; border:none; cursor:pointer;">
                            <div class="panel-item-icon" style="background:#fce8ee; color:#AA4969;">{!! $icono('salir') !!}</div>
                            Cerrar Sesión
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endif

        {{-- ── Hamburger (mobile) ── --}}
        <button class="nav-hamburger" @click="open = !open">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex"
                    stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden"
                    stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- ── Menú móvil ── --}}
    <div x-show="open" x-transition class="nav-mobile sm:hidden">
        @if(Auth::check())

            {{-- User card --}}
            <div class="mob-user">
                <div class="nav-avatar" style="width:38px;height:38px;font-size:15px;">
                    @if(Auth::user()->foto_perfil)
                        <img src="{{ asset('storage/' . Auth::user()->foto_perfil) }}" alt="">
                    @else
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    @endif
                </div>
                <div>
                    <p class="mob-user-name">{{ Auth::user()->name }}</p>
                    <p class="mob-user-email">{{ Auth::user()->email }}</p>
                </div>
            </div>

            {{-- General --}}
            <div class="mob-section">
                <p class="mob-section-label">General</p>
                <a href="{{ route('dashboard') }}" class="mob-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="mob-icon">{!! $icono('inicio') !!}</span> Dashboard
                </a>
                @if(Auth::user()->hasAnyRole(['marketing', 'recursos_humanos', 'administrador']))
                    <a href="{{ route('comunicados.admin.index') }}" class="mob-link {{ request()->routeIs('comunicados.admin.*') ? 'active' : '' }}">
                        <span class="mob-icon">{!! $icono('comunicados') !!}</span> Comunicados
                        @php $pendientesRevision = \App\Models\Comunicado::where('estado', 'en_revision')->where('revisor_id', auth()->id())->count(); @endphp
@if($pendientesRevision)
    <span style="background:#D6A644; color:#473524; font-size:11px; font-weight:800; padding:1px 7px; border-radius:20px;">{{ $pendientesRevision }}</span>
@endif
                        
                    </a>
                @endif
            </div>

            {{-- Solicitudes --}}
            <div class="mob-divider"></div>
            <div class="mob-section">
                <p class="mob-section-label">Solicitudes</p>
                <a href="{{ route('permissions.index') }}" class="mob-link {{ request()->routeIs('permissions.*') ? 'active' : '' }}">
                    <span class="mob-icon">{!! $icono('entrada_salida') !!}</span> Pase de Salida
                </a>
                <a href="{{ route('permisos.index') }}" class="mob-link {{ request()->routeIs('permisos.*') ? 'active' : '' }}">
                    <span class="mob-icon">{!! $icono('ausencias') !!}</span> Control de Ausencias
                </a>
                <a href="{{ route('vacaciones.index') }}" class="mob-link {{ request()->routeIs('vacaciones.*') ? 'active' : '' }}">
                    <span class="mob-icon">{!! $icono('vacaciones') !!}</span> Vacaciones
                </a>
            </div>

            {{-- Administración --}}
            @if(Auth::user()->hasAnyRole(['administrador','recursos_humanos','nomina']) || $puedeFotos)
                <div class="mob-divider"></div>
                <div class="mob-section">
                    <p class="mob-section-label">Administración</p>
                    @if(Auth::user()->hasAnyRole(['administrador','nomina']))
                        <a href="{{ route('empleados.index') }}" class="mob-link {{ request()->routeIs('empleados.*') ? 'active' : '' }}">
                            <span class="mob-icon">{!! $icono('usuarios') !!}</span> Empleados
                        </a>
                        <a href="{{ route('importaciones.index') }}" class="mob-link {{ request()->routeIs('importaciones.*') ? 'active' : '' }}">
                            <span class="mob-icon">{!! $icono('agregar') !!}</span> Alta de empleados (Excel)
                        </a>
                        @unless(Auth::user()->hasAnyRole(['administrador','recursos_humanos']))
                            <a href="{{ route('exportaciones.index') }}" class="mob-link {{ request()->routeIs('exportaciones.*') ? 'active' : '' }}">
                                <span class="mob-icon">{!! $icono('descargas') !!}</span> Mis exportaciones
                            </a>
                        @endunless
                    @endif
                    @if($puedeFotos)
                        <a href="{{ route('fotos.index') }}" class="mob-link {{ request()->routeIs('fotos.*') ? 'active' : '' }}">
                            <span class="mob-icon">{!! $icono('imagen') !!}</span> Fotos oficiales
                            @if($sinFotoOficial)
                                <span style="background:#D6A644; color:#473524; font-size:11px; font-weight:800; padding:1px 7px; border-radius:20px;">{{ $sinFotoOficial }}</span>
                            @endif
                        </a>
                    @endif
                    @if(Auth::user()->hasAnyRole(['administrador','recursos_humanos']))
                        <a href="{{ route('periodos.index') }}" class="mob-link {{ request()->routeIs('periodos.*') ? 'active' : '' }}">
                            <span class="mob-icon">{!! $icono('calendario') !!}</span> Gestionar Períodos
                        </a>
                        <a href="{{ route('dias_inhabiles.index') }}" class="mob-link {{ request()->routeIs('dias_inhabiles.*') ? 'active' : '' }}">
                            <span class="mob-icon">{!! $icono('inhabiles') !!}</span> Días Inhábiles
                        </a>
                        <a href="{{ route('grupos.index') }}" class="mob-link {{ request()->routeIs('grupos.*') ? 'active' : '' }}">
                            <span class="mob-icon">{!! $icono('grupos') !!}</span> Grupos
                        </a>
                    @endif
                </div>
            @endif

            {{-- RH --}}
            @if(Auth::user()->hasAnyRole(['recursos_humanos','administrador']))
                <div class="mob-divider"></div>
                <div class="mob-section">
                    <p class="mob-section-label">Recursos Humanos</p>
                    <a href="{{ route('rh.index') }}" class="mob-link {{ request()->routeIs('rh.index') ? 'active' : '' }}">
                        <span class="mob-icon">{!! $icono('carpeta') !!}</span> Permisos RH
                    </a>
                    <a href="{{ route('solicitudes_permisos.index') }}" class="mob-link {{ request()->routeIs('solicitudes_permisos.*') ? 'active' : '' }}">
                        <span class="mob-icon">{!! $icono('ausencias') !!}</span> Control de Ausencias
                    </a>
                    <a href="{{ route('solicitudes_vacaciones.index') }}" class="mob-link {{ request()->routeIs('solicitudes_vacaciones.*') ? 'active' : '' }}">
                        <span class="mob-icon">{!! $icono('vacaciones') !!}</span> Control de Vacaciones
                    </a>
                    <a href="{{ route('vacaciones.espontanea.create') }}" class="mob-link {{ request()->routeIs('vacaciones.espontanea.*') ? 'active' : '' }}">
                        <span class="mob-icon">{!! $icono('agregar') !!}</span> Vacación Espontánea
                    </a>
                    <a href="{{ route('exportaciones.index') }}" class="mob-link {{ request()->routeIs('exportaciones.*') ? 'active' : '' }}">
                        <span class="mob-icon">{!! $icono('descargas') !!}</span> Mis exportaciones
                    </a>
                </div>
            @endif

            {{-- Multimedia --}}
            @if(Auth::user()->hasAnyRole(['marketing','administrador']))
                <div class="mob-divider"></div>
                <div class="mob-section">
                    <p class="mob-section-label">Multimedia</p>
                    <a href="{{ route('carrusel.index') }}" class="mob-link {{ request()->routeIs('carrusel.*') ? 'active' : '' }}">
                        <span class="mob-icon">{!! $icono('imagen') !!}</span> Carrusel
                    </a>
                </div>
            @endif

            {{-- Cuenta --}}
            <div class="mob-divider"></div>
            <div class="mob-section">
                <p class="mob-section-label">Cuenta</p>
                <a href="{{ route('profile.edit') }}" class="mob-link">
                    <span class="mob-icon">{!! $icono('ajustes') !!}</span> Mi Perfil
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="mob-link" style="width:100%; text-align:left; background:none; border:none; cursor:pointer; color:rgba(255,180,180,.9);">
                        <span class="mob-icon">{!! $icono('salir') !!}</span> Cerrar Sesión
                    </button>
                </form>
            </div>

        @else
            <div style="padding:16px;">
                <a href="{{ route('login') }}" class="mob-link">Iniciar Sesión</a>
            </div>
        @endif
    </div>
</nav>
