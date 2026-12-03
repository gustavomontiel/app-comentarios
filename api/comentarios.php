<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/database.php';

$pdo = getDatabaseConnection();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    // RN-004 y D-03: Comentarios en orden descendente con desempate por id
    $stmtComentarios = $pdo->query(
        "SELECT id, autor, contenido, fechaCreacion FROM comentarios ORDER BY fechaCreacion DESC, id DESC"
    );
    $comentarios = $stmtComentarios->fetchAll();

    // Consultar respuestas para cada comentario (RN-005: orden ascendente con desempate por id)
    $stmtRespuestas = $pdo->prepare(
        "SELECT id, comentarioId, autor, contenido, fechaCreacion FROM respuestas WHERE comentarioId = ? ORDER BY fechaCreacion ASC, id ASC"
    );

    foreach ($comentarios as &$c) {
        $stmtRespuestas->execute([$c['id']]);
        $c['respuestas'] = $stmtRespuestas->fetchAll();
    }

    echo json_encode($comentarios, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $autor = trim((string)($input['autor'] ?? ''));
    $contenido = trim((string)($input['contenido'] ?? ''));

    // RN-003, RN-007: Autor obligatorio (VARCHAR 100 max)
    if ($autor === '') {
        http_response_code(400);
        echo json_encode(['error' => 'El autor es obligatorio.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    if (mb_strlen($autor, 'UTF-8') > 100) {
        http_response_code(400);
        echo json_encode(['error' => 'El autor no puede superar los 100 caracteres.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // RN-001, RN-002: Contenido entre 3 y 500 caracteres, no vacío
    $len = mb_strlen($contenido, 'UTF-8');
    if ($len < 3 || $len > 500) {
        http_response_code(400);
        echo json_encode(['error' => 'El contenido debe tener entre 3 y 500 caracteres.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $fechaCreacion = (new DateTimeImmutable())->format('Y-m-d H:i:s.u');

    // D-01: Sentencia preparada PDO
    $stmt = $pdo->prepare(
        "INSERT INTO comentarios (autor, contenido, fechaCreacion) VALUES (?, ?, ?)"
    );
    $stmt->execute([$autor, $contenido, $fechaCreacion]);
    $id = (int)$pdo->lastInsertId();

    http_response_code(201);
    echo json_encode([
        'id' => $id,
        'autor' => $autor,
        'contenido' => $contenido,
        'fechaCreacion' => $fechaCreacion,
        'respuestas' => []
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Método no permitido.'], JSON_UNESCAPED_UNICODE);
