@php
    $lista = $e->estado === 'lista';
    $quincenal = ! empty($e->filtros['corte']);
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $e->titulo }}</title>
</head>
<body style="margin:0; padding:0; background:#f4eff7; font-family:'Segoe UI', Arial, sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f4eff7; padding:32px 0;">
    <tr>
        <td align="center">
            <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px; width:100%;">
                <tr>
                    <td style="background:#6A2C75; border-radius:16px 16px 0 0; padding:24px 36px; text-align:center;">
                        <p style="margin:0; font-size:13px; color:#EED39B; letter-spacing:.08em; text-transform:uppercase; font-weight:700;">Recursos Humanos · Intranet Dasavena</p>
                    </td>
                </tr>
                <tr>
                    <td style="background:#fff; padding:28px 36px 8px;">
                        <h1 style="margin:0 0 8px; font-size:21px; font-weight:800; color:#2c1a30;">
                            {{ $lista ? ($quincenal ? 'Reporte quincenal de empleados' : 'Tu exportación está lista') : 'No se pudo generar tu exportación' }}
                        </h1>
                        <p style="margin:0; font-size:14px; color:#7a6682; line-height:1.6;">
                            {{ $lista
                                ? ($quincenal
                                    ? 'El Excel con todos los empleados, activos e inactivos, ya está en «Mis exportaciones». Sirve para revisar altas y bajas. Llega solo el 1 y el 16 de cada mes.'
                                    : 'Ya puedes descargarla desde la intranet, en «Mis exportaciones».')
                                : 'Revisa el detalle en «Mis exportaciones» y vuelve a intentarlo. Si se repite, avisa a Sistemas.' }}
                        </p>
                    </td>
                </tr>
                <tr>
                    <td style="background:#fff; padding:16px 36px 0;">
                        <table width="100%" cellpadding="0" cellspacing="0" style="background:#f3eef5; border:1px solid #e6d9ed; border-radius:10px;">
                            <tr>
                                <td style="padding:14px 16px;">
                                    <p style="margin:0; font-size:14px; font-weight:700; color:#2c1a30;">{{ $e->titulo }}</p>
                                    <p style="margin:3px 0 0; font-size:12px; color:#7a6682;">{{ $e->descripcion_filtros }}</p>
                                    @if($lista)
                                        <p style="margin:3px 0 0; font-size:12px; color:#7a6682;">
                                            {{ $e->total }} {{ $e->total === 1 ? 'registro' : 'registros' }} ·
                                            disponible hasta el {{ $e->expira_en->locale('es')->isoFormat('D [de] MMMM') }}
                                        </p>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="background:#fff; padding:24px 36px 28px;" align="center">
                        <a href="{{ $url }}" style="display:inline-block; background:#6A2C75; color:#fff; text-decoration:none; font-size:14px; font-weight:700; padding:13px 32px; border-radius:9px;">
                            Ir a Mis exportaciones
                        </a>
                        <p style="margin:12px 0 0; font-size:11px; color:#BBA4C0;">Por seguridad, la descarga pide iniciar sesión en la intranet.</p>
                    </td>
                </tr>
                <tr>
                    <td style="background:#f7f3ef; border-top:1.5px solid #e6d9ed; border-radius:0 0 16px 16px; padding:16px 36px; text-align:center;">
                        <p style="margin:0; font-size:11px; color:#BBA4C0;">Correo automático de la Intranet Dasavena. @if($quincenal) Lo reciben Recursos Humanos y Nómina. @else Si no pediste esta exportación, puedes ignorarlo. @endif</p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
