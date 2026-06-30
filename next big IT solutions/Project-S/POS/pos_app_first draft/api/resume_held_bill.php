<?php
// api/resume_held_bill.php
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';

$id = $_GET['id'] ?? null;
if (!$id) { echo json_encode(['success'=>false,'message'=>'No id']); exit; }

try {
    $stmt = $pdo->prepare("SELECT id, name, data, total FROM held_bills WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) { echo json_encode(['success'=>false,'message'=>'Not found']); exit; }
    echo json_encode(['success'=>true,'held'=>$row]);
} catch (Exception $e) {
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}
