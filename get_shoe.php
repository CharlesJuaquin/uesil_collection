<?php
header('Content-Type: application/json');
require_once 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid ID']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM shoes WHERE id = :id");
$stmt->execute([':id' => $id]);
$shoe = $stmt->fetch();

if (!$shoe) {
    http_response_code(404);
    echo json_encode(['error' => 'Shoe not found']);
    exit;
}

echo json_encode($shoe);
?>
