<?php
// api/delete_held_bill.php
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
$id = $data['id'] ?? null;
if (!$id) { echo json_encode(['success'=>false,'message'=>'No id']); exit; }

try {
    $stmt = $pdo->prepare("DELETE FROM held_bills WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode(['success'=>true]);
} catch (Exception $e) {
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}
