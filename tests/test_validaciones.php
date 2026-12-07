<?php

require_once __DIR__ . '/../src/validaciones.php';

$casos = [
    ["Teclado", true],
    ["", false],
    ["   ", false],
    ["Mouse", true]
];

$pasaron = 0;
$faltaron = 0;

echo "\n=== PRUEBAS DE NOMBRE ===\n";

foreach ($casos as [$entrada, $esperado]) {
    $obtenido = validarNombreProducto($entrada);

    if ($obtenido === $esperado) {
        $pasaron++;
        echo "APROBADO - Nombre: '$entrada'\n";
    } else {
        $faltaron++;
        echo "FALLIDO - Nombre: '$entrada'\n";
    }
}

$casosCantidad = [
    [10, true],
    [1, true],
    [0, true],
    [-5, false],
    [-7, false],
    ["abc", false],
    ["", false],
    ["2.5", false],
    ["0", true],
    ["10", true]
];

echo "\n=== PRUEBAS DE CANTIDAD ===\n";

foreach ($casosCantidad as [$entrada, $esperado]) {
    $obtenido = validarCantidadProducto($entrada);

    if ($obtenido === $esperado) {
        $pasaron++;
        echo "APROBADO - Cantidad: $entrada\n";
    } else {
        $faltaron++;
        echo "FALLIDO - Cantidad: $entrada\n";
    }
}

echo "\nTotal APROBADO: $pasaron\n";
echo "\nTotal FALLIDO: $faltaron\n";

exit($faltaron > 0 ? 1 : 0);