<?php

return [
    /*
    | Reporte quincenal de empleados (el 1 y el 16 de cada mes).
    | Lo reciben quienes tengan estos roles, más los correos extra del .env
    | (separados por coma), por ejemplo la gerente de RH.
    */
    'empleados_quincenal' => [
        'roles' => ['nomina'],
        'extra' => array_filter(array_map('trim', explode(',', (string) env('REPORTE_EMPLEADOS_EXTRA', '')))),
    ],
];
