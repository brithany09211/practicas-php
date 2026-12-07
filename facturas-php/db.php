<?php
$host = '127.0.0.1';
$baseDatos = 'facturas_db';
$usuario = 'root';
$contrasena = '';

try {
    // PDO es el objeto JDBC 
    $pdo = new PDO(
        "mysql:host=$host;dbname=$baseDatos;charset=utf8mb4",
        $usuario,
        $contrasena
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $error) {
    exit('No se pudo conectar con MySQL. Comprueba que Laragon esté iniciado.');
}

function escapar($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}
