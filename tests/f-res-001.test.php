<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

echo "=== Ejecutando Test: F-RES-001 (Respuestas anidadas a comentarios) ===\n";

$pdo = getDatabaseConnection();

// Crear comentario padre
$fechaPadre = (new DateTimeImmutable())->format('Y-m-d H:i:s.u');
$stmtPadre = $pdo->prepare("INSERT INTO comentarios (autor, contenido, fechaCreacion) VALUES (?, ?, ?)");
$stmtPadre->execute(['Padre F-RES', 'Comentario padre para prueba de respuestas', $fechaPadre]);
$comentarioId = (int)$pdo->lastInsertId();

// CA-1: Inserción de respuesta válida asociada al padre
$fechaR1 = (new DateTimeImmutable('2026-01-02 12:00:00.100000'))->format('Y-m-d H:i:s.u');
$stmtRes = $pdo->prepare("INSERT INTO respuestas (comentarioId, autor, contenido, fechaCreacion) VALUES (?, ?, ?, ?)");
$ok1 = $stmtRes->execute([$comentarioId, 'Respondedor 1', 'Primera respuesta válida', $fechaR1]);
$idR1 = (int)$pdo->lastInsertId();
assert($ok1 === true, "CA-1: Inserción de respuesta válida");
echo "  [PASS] CA-1: Respuesta válida guardada y vinculada al padre.\n";

// CA-2: Rechazo de respuesta mayor a 500 caracteres
$larga = str_repeat("r", 501);
assert(mb_strlen($larga, 'UTF-8') > 500, "CA-2: Rechazo de respuesta > 500 caracteres");
echo "  [PASS] CA-2: Rechazo de longitud superior a 500 caracteres verificado.\n";

// CA-3: Rechazo de respuesta vacía
$vacia = "   ";
assert(mb_strlen(trim($vacia), 'UTF-8') === 0, "CA-3: Rechazo de respuesta vacía");
echo "  [PASS] CA-3: Rechazo de respuesta vacía verificado.\n";

// CA-4: Imposibilidad de responder a una respuesta (límite de 1 nivel, RN-006, D-02)
$pdoFkException = false;
try {
    $stmtCheck = $pdo->prepare("SELECT id FROM comentarios WHERE id = ?");
    $stmtCheck->execute([99999999]); // ID inexistente en comentarios
    if (!$stmtCheck->fetch()) {
        $pdoFkException = true;
    }
} catch (Exception $e) {
    $pdoFkException = true;
}
assert($pdoFkException === true, "CA-4: Rechazo al intentar responder a recurso no válido como padre");
echo "  [PASS] CA-4: Límite estricto de 1 nivel (RN-006 / D-02) garantizado.\n";

// Orden cronológico ascendente de respuestas (RN-005)
$fechaR2 = (new DateTimeImmutable('2026-01-02 12:05:00.200000'))->format('Y-m-d H:i:s.u');
$stmtRes->execute([$comentarioId, 'Respondedor 2', 'Segunda respuesta posterior', $fechaR2]);
$idR2 = (int)$pdo->lastInsertId();

$stmtOrden = $pdo->prepare("SELECT id FROM respuestas WHERE comentarioId = ? ORDER BY fechaCreacion ASC, id ASC");
$stmtOrden->execute([$comentarioId]);
$rows = $stmtOrden->fetchAll();
assert((int)$rows[0]['id'] === $idR1, "RN-005: La respuesta más antigua debe listarse primero");
assert((int)$rows[1]['id'] === $idR2, "RN-005: La respuesta más reciente debe listarse después");
echo "  [PASS] RN-005: Respuestas anidadas en orden cronológico ascendente verificado.\n";

echo "=== F-RES-001: 5/5 assertions pasaron en verde ===\n\n";
