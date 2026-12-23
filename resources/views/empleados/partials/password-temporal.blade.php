{{-- Contraseña temporal recién generada. Sale una sola vez: después de recargar ya no se puede volver a ver. --}}
@if (session('password_temporal'))
    @php($t = session('password_temporal'))
    <div style="border:1.5px solid #e9c46a; background:#fffbeb; border-radius:10px; padding:16px 18px; margin-bottom:20px;">
        <div style="display:flex; gap:10px; align-items:flex-start;">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#b7791f" stroke-width="1.6" aria-hidden="true" style="flex:none; margin-top:2px;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
            </svg>
            <div style="flex:1;">
                <p style="margin:0; font-weight:700; color:#2c1a30;">Contraseña temporal de {{ $t['nombre'] }}</p>
                <p style="margin:4px 0 10px; font-size:13px; color:#5c4a63;">
                    Entrégala al empleado. Solo se muestra ahora; al entrar por primera vez tendrá que cambiarla.
                </p>
                <div style="display:flex; flex-wrap:wrap; gap:24px; font-size:14px;">
                    <span>Usuario: <strong style="font-family:ui-monospace,monospace;">{{ $t['usuario'] }}</strong></span>
                    <span>Contraseña: <strong style="font-family:ui-monospace,monospace; letter-spacing:1px;">{{ $t['password'] }}</strong></span>
                </div>
            </div>
        </div>
    </div>
@endif
