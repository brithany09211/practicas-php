<?php
require_once __DIR__ . '/db.php';

// el borrado solo se acepta al enviar el formulario por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}
//convertimos el id a entero i si es válido, borramos esa factura
$id = (int) ($_POST['id'] ?? 0);
if ($id > 0) {
    $borrar = $pdo->prepare('DELETE FROM facturas WHERE id = :id');
    $borrar->execute([':id' => $id]);
}

header('Location: index.php');
exit;
