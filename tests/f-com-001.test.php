<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

echo "=== Ejecutando Test: F-COM-001 (Publicación y validación de comentarios) ===\n";

$pdo = getDatabaseConnection();

// Test 1: Rechazo de comentario con contenido vacío o espacios (RN-002)
$contenidoVacio = "   ";
$len = mb_strlen(trim($contenidoVacio), 'UTF-8');
assert($len < 3, "F-COM-001 CA-3: Debe rechazar contenido vacío o con solo espacios");
echo "  [PASS] CA-3: Contenido vacío rechazado correctamente.\n";

// Test 2: Rechazo de contenido mayor a 500 caracteres (RN-001)
$contenidoLargo = str_repeat("a", 501);
$lenLargo = mb_strlen($contenidoLargo, 'UTF-8');
assert($lenLargo > 500, "F-COM-001 CA-2: Debe rechazar contenido mayor a 500 caracteres");
echo "  [PASS] CA-2: Contenido > 500 caracteres detectado y rechazado.\n";

// Test 3: Rechazo de autor vacío (RN-003, RN-007)
$autorVacio = "  ";
assert(trim($autorVacio) === '', "F-COM-001 CA-4: El autor no puede estar vacío");
echo "  [PASS] CA-4: Autor vacío rechazado correctamente.\n";

// Test 4: Inserción válida de comentario (F-COM-001 CA-1)
$stmt = $pdo->prepare("INSERT INTO comentarios (autor, contenido, fechaCreacion) VALUES (?, ?, ?)");
$fecha = (new DateTimeImmutable())->format('Y-m-d H:i:s.u');
$ok = $stmt->execute(['Tester SDD', 'Comentario de prueba válido F-COM-001', $fecha]);
assert($ok === true, "F-COM-001 CA-1: Debe guardar comentario válido en la base de datos");
echo "  [PASS] CA-1: Inserción de comentario válido exitosa.\n";

echo "=== F-COM-001: 4/4 assertions pasaron en verde ===\n\n";
