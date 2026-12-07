<?php
require_once __DIR__ . '/db.php';

$id = 0;
$factura = [
    'numero_factura' => '',
    'cliente' => '',
    'fecha_emision' => date('Y-m-d'),
    'base_imponible' => '',
    'iva_porcentaje' => '21',
];
$errores = [];
$mensajeError = '';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
}

// POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $factura['numero_factura'] = trim($_POST['numero_factura'] ?? '');
    $factura['cliente'] = trim($_POST['cliente'] ?? '');
    $factura['fecha_emision'] = trim($_POST['fecha_emision'] ?? '');
    $factura['base_imponible'] = str_replace(',', '.', trim($_POST['base_imponible'] ?? ''));
    $factura['iva_porcentaje'] = trim($_POST['iva_porcentaje'] ?? '21');

    // Validación:
    if ($factura['numero_factura'] === '') {
        $errores[] = 'Escribe el número de factura.';
    }
    if ($factura['cliente'] === '') {
        $errores[] = 'Escribe el nombre del cliente.';
    }
    if ($factura['fecha_emision'] === '') {
        $errores[] = 'Selecciona la fecha de emisión.';
    }
    if (!is_numeric($factura['base_imponible']) || (float) $factura['base_imponible'] <= 0) {
        $errores[] = 'La base imponible debe ser mayor que 0.';
    }
    if (!ctype_digit($factura['iva_porcentaje']) || (int) $factura['iva_porcentaje'] > 100) {
        $errores[] = 'El IVA debe ser un número entero entre 0 y 100.';
    }

    // comprueba que no se repita el número:
    if ($factura['numero_factura'] !== '') {
        $sqlDuplicado = 'SELECT id FROM facturas WHERE numero_factura = :numero';
        $parametrosDuplicado = [':numero' => $factura['numero_factura']];
        if ($id > 0) {
            $sqlDuplicado .= ' AND id <> :id';
            $parametrosDuplicado[':id'] = $id;
        }
        $comprobar = $pdo->prepare($sqlDuplicado);
        $comprobar->execute($parametrosDuplicado);
        if ($comprobar->fetch()) {
            $errores[] = 'Ese número de factura ya existe.';
        }
    }

    // si no hay errores, calculamos el total y guardamos con INSERT o UPDATE
    if ($errores === []) {
        $base = (float) $factura['base_imponible'];
        $iva = (int) $factura['iva_porcentaje'];
        $total = round($base + ($base * $iva / 100), 2);

        if ($id > 0) {
            $sql = 'UPDATE facturas
                    SET numero_factura = :numero, cliente = :cliente,
                        fecha_emision = :fecha, base_imponible = :base,
                        iva_porcentaje = :iva, total = :total
                    WHERE id = :id';
        } else {
            $sql = 'INSERT INTO facturas
                    (numero_factura, cliente, fecha_emision, base_imponible, iva_porcentaje, total)
                    VALUES (:numero, :cliente, :fecha, :base, :iva, :total)';
        }

        $guardar = $pdo->prepare($sql);
        $parametros = [
            ':numero' => $factura['numero_factura'],
            ':cliente' => $factura['cliente'],
            ':fecha' => $factura['fecha_emision'],
            ':base' => $base,
            ':iva' => $iva,
            ':total' => $total,
        ];
        if ($id > 0) {
            $parametros[':id'] = $id;
        }
        $guardar->execute($parametros);

        // evitar duplicados
        header('Location: index.php');
        exit;
    }
}

// si es edición y aún no hemos enviado el formulario, cargamos la factura de la base de datos
if ($id > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $buscar = $pdo->prepare('SELECT * FROM facturas WHERE id = :id');
    $buscar->execute([':id' => $id]);
    $resultado = $buscar->fetch();
    if (!$resultado) {
        http_response_code(404);
        exit('No se encontró esa factura.');
    }
    $factura = $resultado;
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $id > 0 ? 'Editar factura' : 'Nueva factura' ?></title>
    <link rel="stylesheet" href="assets/estilos.css">
    <script src="assets/app.js" defer></script>
</head>
<body>
<main class="contenedor contenedor-formulario">
    <header class="cabecera">
        <div><p class="sobre-titulo">Administración</p>
            <h1><?= $id > 0 ? 'Editar factura' : 'Nueva factura' ?></h1></div>
        <a class="boton boton-secundario" href="index.php">Volver al listado</a>
    </header>

    <?php if ($errores): ?>
        <div class="aviso aviso-error" role="alert"><ul>
            <?php foreach ($errores as $error): ?>
                <li><?= escapar($error) ?></li>
            <?php endforeach; ?>
        </ul></div>
    <?php endif; ?>

    <section class="panel">
        <form id="formulario-factura" method="post">
            <input type="hidden" name="id" value="<?= (int) $id ?>">
            <div class="rejilla-formulario">
                <div class="campo"><label for="numero_factura">Número de factura</label>
                    <input id="numero_factura" name="numero_factura" maxlength="30" required
                           value="<?= escapar((string) $factura['numero_factura']) ?>"></div>
                <div class="campo"><label for="cliente">Cliente</label>
                    <input id="cliente" name="cliente" maxlength="150" required
                           value="<?= escapar((string) $factura['cliente']) ?>"></div>
                <div class="campo"><label for="fecha_emision">Fecha de emisión</label>
                    <input id="fecha_emision" name="fecha_emision" type="date" required
                           value="<?= escapar((string) $factura['fecha_emision']) ?>"></div>
                <div class="campo"><label for="base_imponible">Base imponible (€)</label>
                    <input id="base_imponible" name="base_imponible" type="number" min="0.01" step="0.01" required
                           value="<?= escapar((string) $factura['base_imponible']) ?>"></div>
                <div class="campo"><label for="iva_porcentaje">IVA (%)</label>
                    <input id="iva_porcentaje" name="iva_porcentaje" type="number" min="0" max="100" step="1" required
                           value="<?= escapar((string) $factura['iva_porcentaje']) ?>"></div>
                <div class="campo"><label for="total">Total (€)</label>
                    <input id="total" type="number" step="0.01" readonly></div>
            </div>
            <div class="pie-formulario">
                <a class="boton boton-secundario" href="index.php">Cancelar</a>
                <button class="boton boton-principal" type="submit">
                    <?= $id > 0 ? 'Guardar cambios' : 'Crear factura' ?>
                </button>
            </div>
        </form>
    </section>
</main>
</body>
</html>
