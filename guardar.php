<?php

$idSolicitud = bin2hex(random_bytes(8));
$inicioSolicitud = microtime(true);

// Funcion para registrar las etapas de la solicitud
function registrarEtapa(
    string $id,
    string $etapa,
    float $inicio
): void {

    $tiempoMs = round((microtime(true) - $inicio) * 1000, 2);

    $mensaje = date('c')
        . " | solicitud=$id"
        . " | etapa=$etapa"
        . " | transcurrido_ms=$tiempoMs"
        . PHP_EOL;

    error_log(
        $mensaje,
        3,
        'C:/xampp/inventario-logs/eventos.log'
    );
}

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/src/validaciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Etapa 1: Recepcion de la solicitud
registrarEtapa($idSolicitud, 'recepcion', $inicioSolicitud);

$nombre = trim($_POST['nombre'] ?? '');
$cantidad = $_POST['cantidad'] ?? '';

if ($nombre === '' || $cantidad === '') {
    header('Location: index.php?estado=incompleto');
    exit;
}

if (!validarCantidadProducto($cantidad)) {

    // Registrar evento rechazado
    $mensaje = date('c')
        . " | solicitud=$idSolicitud"
        . " | WARNING | Registro rechazado: cantidad invalida"
        . PHP_EOL;

    error_log(
        $mensaje,
        3,
        'C:/xampp/inventario-logs/eventos.log'
    );

    header('Location: index.php?estado=cantidad_invalida');
    exit;
}

// Etapa 2: Validacion correcta
registrarEtapa(
    $idSolicitud,
    'validacion_correcta',
    $inicioSolicitud
);

// Guardar en la base de datos
$sentencia = $conexion->prepare(
    'INSERT INTO productos (nombre, cantidad)
     VALUES (:nombre, :cantidad)'
);

// Etapa 3: Inicio de insercion
registrarEtapa(
    $idSolicitud,
    'inicio_insercion',
    $inicioSolicitud
);

$sentencia->execute([
    'nombre' => $nombre,
    'cantidad' => (int) $cantidad
]);

// Etapa 4: Fin de insercion
registrarEtapa(
    $idSolicitud,
    'fin_insercion',
    $inicioSolicitud
);

// Registrar evento exitoso
$mensaje = date('c')
    . " | solicitud=$idSolicitud"
    . " | INFO | Producto registrado correctamente"
    . PHP_EOL;

error_log(
    $mensaje,
    3,
    'C:/xampp/inventario-logs/eventos.log'
);

// Etapa 5: Envio de redireccion
registrarEtapa(
    $idSolicitud,
    'envio_redireccion',
    $inicioSolicitud
);

header('Location: index.php?estado=guardado');
exit;