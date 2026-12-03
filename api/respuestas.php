<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/database.php';

$pdo = getDatabaseConnection();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $comentarioId = isset($input['comentarioId']) ? (int)$input['comentarioId'] : 0;
    $autor = trim((string)($input['autor'] ?? ''));
    $contenido = trim((string)($input['contenido'] ?? ''));

    // Verificar que el comentario padre exista (RN-006, D-02)
    $stmtPadre = $pdo->prepare("SELECT id FROM comentarios WHERE id = ?");
    $stmtPadre->execute([$comentarioId]);
    if (!$stmtPadre->fetch()) {
        http_response_code(400);
        echo json_encode(['error' => 'El comentario padre no existe o no es válido.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // RN-003, RN-007: Autor obligatorio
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

    // RN-001, RN-002: Contenido entre 3 y 500 caracteres
    $len = mb_strlen($contenido, 'UTF-8');
    if ($len === 0) {
        http_response_code(400);
        echo json_encode(['error' => 'La respuesta no puede estar vacía.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    if ($len > 500) {
        http_response_code(400);
        echo json_encode(['error' => 'La respuesta no puede superar los 500 caracteres.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    if ($len < 3) {
        http_response_code(400);
        echo json_encode(['error' => 'La respuesta debe tener al menos 3 caracteres.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $fechaCreacion = (new DateTimeImmutable())->format('Y-m-d H:i:s.u');

    // D-01, D-02: Persistencia en tabla independiente respuestas con FK
    $stmt = $pdo->prepare(
        "INSERT INTO respuestas (comentarioId, autor, contenido, fechaCreacion) VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$comentarioId, $autor, $contenido, $fechaCreacion]);
    $id = (int)$pdo->lastInsertId();

    http_response_code(201);
    echo json_encode([
        'id' => $id,
        'comentarioId' => $comentarioId,
        'autor' => $autor,
        'contenido' => $contenido,
        'fechaCreacion' => $fechaCreacion
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Método no permitido.'], JSON_UNESCAPED_UNICODE);
