<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Empleados sin foto oficial</title></head>
<body style="margin:0; padding:0; background:#f4eff7; font-family:'Segoe UI',Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4eff7; padding:32px 0;">
    <tr><td align="center">
        <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px; width:100%;">

            {{-- Header --}}
            <tr><td style="background:linear-gradient(135deg,#6A2C75 0%,#9b4dab 100%); border-radius:16px 16px 0 0; padding:28px 36px; text-align:center;">
                <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" style="height:72px; width:auto; display:block; margin:0 auto 12px;">
                <p style="margin:0; font-size:13px; color:rgba(255,255,255,.75); letter-spacing:.06em; text-transform:uppercase; font-weight:600;">Sistema de Recursos Humanos</p>
            </td></tr>

            {{-- Aviso --}}
            <tr><td style="background:#fff; padding:28px 36px 0;">
                <table width="100%" cellpadding="0" cellspacing="0" style="background:#faf3e0; border:1.5px solid #EED39B; border-radius:10px; padding:14px 16px; margin-bottom:20px;">
                    <tr>
                        <td style="width:36px; padding-right:12px; vertical-align:middle;">
                            <div style="width:32px; height:32px; border-radius:8px; background:#D6A644; color:#fff; font-size:16px; font-weight:800; text-align:center; line-height:32px;">{{ count($empleados) }}</div>
                        </td>
                        <td>
                            <p style="margin:0; font-size:15px; font-weight:800; color:#8a6a1f;">
                                {{ count($empleados) === 1 ? 'Empleado nuevo sin foto oficial' : 'Empleados nuevos sin foto oficial' }}
                            </p>
                            <p style="margin:3px 0 0; font-size:12px; color:#8a6a1f;">{{ $registradoPor }} {{ count($empleados) === 1 ? 'lo dio' : 'los dio' }} de alta en la intranet.</p>
                        </td>
                    </tr>
                </table>
                <h1 style="margin:0 0 6px; font-size:20px; font-weight:800; color:#2c1a30;">Hola</h1>
                <p style="margin:0; font-size:14px; color:#7a6682; line-height:1.6;">
                    {{ count($empleados) === 1 ? 'Este empleado necesita' : 'Estos empleados necesitan' }} su <strong style="color:#6A2C75;">foto oficial</strong>.
                    Se usa en las felicitaciones de cumpleaños y aniversario: de frente y con fondo claro.
                </p>
            </td></tr>

            {{-- Lista --}}
            <tr><td style="background:#fff; padding:20px 36px 0;">
                <p style="margin:0 0 12px; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:#6A2C75;">Esperan su foto</p>
                <table width="100%" cellpadding="0" cellspacing="0">
                    @foreach (array_slice($empleados, 0, 15) as $e)
                        <tr><td style="padding:8px 0; border-bottom:1px solid #f0e6f5;">
                            <table width="100%"><tr>
                                <td style="font-size:13px; font-weight:600; color:#2c1a30;">{{ $e['nombre'] }}</td>
                                <td style="text-align:right;">
                                    @if ($e['clave'] !== '')
                                        <span style="background:#f3eef5; color:#6A2C75; font-size:12px; font-weight:700; padding:2px 10px; border-radius:20px;">No. {{ $e['clave'] }}</span>
                                    @endif
                                </td>
                            </tr></table>
                        </td></tr>
                    @endforeach
                </table>
                @if (count($empleados) > 15)
                    <p style="margin:8px 0 0; font-size:12px; color:#7a6682;">y {{ count($empleados) - 15 }} más.</p>
                @endif
            </td></tr>

            {{-- Botón --}}
            <tr><td style="background:#fff; padding:24px 36px 28px; text-align:center;">
                <a href="{{ route('fotos.index') }}" style="display:inline-block; background:#6A2C75; color:#fff; text-decoration:none; font-size:14px; font-weight:700; padding:12px 28px; border-radius:9px;">Subir fotos</a>
                <p style="margin:12px 0 0; font-size:12px; color:#7a6682;">
                    En total, {{ $pendientesTotal }} {{ $pendientesTotal === 1 ? 'empleado no tiene' : 'empleados no tienen' }} foto oficial.
                </p>
            </td></tr>

            {{-- Footer --}}
            <tr><td style="background:#f7f3ef; border-top:1.5px solid #e6d9ed; border-radius:0 0 16px 16px; padding:18px 36px; text-align:center;">
                <p style="margin:0 0 4px; font-size:12px; color:#7a6682;">Este correo fue generado automáticamente por <strong style="color:#6A2C75;">{{ config('app.name') }}</strong></p>
                <p style="margin:0; font-size:11px; color:#BBA4C0;">Por favor no respondas a este correo.</p>
            </td></tr>

        </table>
    </td></tr>
</table>
</body>
</html>