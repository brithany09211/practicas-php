<?php
require_once __DIR__ . '/db.php';

$consulta = $pdo->query('SELECT * FROM facturas ORDER BY id DESC');
$facturas = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Facturas</title>
    <link rel="stylesheet" href="assets/estilos.css">
</head>
<body>
<main class="contenedor">
    <header class="cabecera">
        <div><p class="sobre-titulo">Administración</p><h1>Facturas</h1></div>
        <a class="boton boton-principal" href="formulario.php">Nueva factura</a>
    </header>

    <section class="panel">
        <?php if (count($facturas) === 0): ?>
            <p class="vacio">Todavía no hay facturas.</p>
        <?php else: ?>
            <div class="tabla-contenedor"><table>
                <thead><tr>
                    <th>Número</th><th>Cliente</th><th>Fecha</th>
                    <th>Base</th><th>IVA</th><th>Total</th><th>Acciones</th>
                </tr></thead>
                <tbody>
                <?php foreach ($facturas as $factura): ?>
                    <tr>
                        <td><?= escapar($factura['numero_factura']) ?></td>
                        <td><?= escapar($factura['cliente']) ?></td>
                        <td><?= escapar($factura['fecha_emision']) ?></td>
                        <td><?= number_format($factura['base_imponible'], 2, ',', '.') ?> €</td>
                        <td><?= (int) $factura['iva_porcentaje'] ?>%</td>
                        <td><strong><?= number_format($factura['total'], 2, ',', '.') ?> €</strong></td>
                        <td><div class="acciones">
                            <a class="boton boton-secundario" href="formulario.php?id=<?= (int) $factura['id'] ?>">Editar</a>
                            <form action="eliminar.php" method="post" onsubmit="return confirm('¿Eliminar esta factura?');">
                                <input type="hidden" name="id" value="<?= (int) $factura['id'] ?>">
                                <button class="boton boton-peligro" type="submit">Eliminar</button>
                            </form>
                        </div></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table></div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
