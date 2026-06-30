<?php
// api/get_held_bills.php
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';
try {
    $stmt = $pdo->query("SELECT id, name, data, total, created_at FROM held_bills ORDER BY created_at DESC");
    $rows = $stmt->fetchAll();
    echo json_encode(['success'=>true,'held'=>$rows]);
} catch (Exception $e) {
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}
