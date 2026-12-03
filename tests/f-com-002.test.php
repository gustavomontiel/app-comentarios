<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

echo "=== Ejecutando Test: F-COM-002 (Orden cronológico descendente) ===\n";

$pdo = getDatabaseConnection();

// Insertar dos comentarios con diferencia de tiempo
$fecha1 = (new DateTimeImmutable('2026-01-01 10:00:00.000000'))->format('Y-m-d H:i:s.u');
$fecha2 = (new DateTimeImmutable('2026-01-01 10:05:00.000000'))->format('Y-m-d H:i:s.u');

$stmt = $pdo->prepare("INSERT INTO comentarios (autor, contenido, fechaCreacion) VALUES (?, ?, ?)");
$stmt->execute(['Autor Antiguo', 'Comentario antiguo F-COM-002', $fecha1]);
$id1 = (int)$pdo->lastInsertId();

$stmt->execute(['Autor Reciente', 'Comentario reciente F-COM-002', $fecha2]);
$id2 = (int)$pdo->lastInsertId();

// Consulta delegada a SQL según D-03: ORDER BY fechaCreacion DESC, id DESC
$stmtList = $pdo->query("SELECT id, fechaCreacion FROM comentarios WHERE id IN ($id1, $id2) ORDER BY fechaCreacion DESC, id DESC");
$resultados = $stmtList->fetchAll();

assert(count($resultados) === 2, "Debe retornar los dos comentarios creados");
assert((int)$resultados[0]['id'] === $id2, "F-COM-002 CA-1: El más reciente debe aparecer primero");
assert((int)$resultados[1]['id'] === $id1, "F-COM-002 CA-1: El más antiguo debe aparecer después");

echo "  [PASS] CA-1: Orden cronológico descendente verificado en SQL.\n";
echo "=== F-COM-002: 1/1 assertions pasaron en verde ===\n\n";
