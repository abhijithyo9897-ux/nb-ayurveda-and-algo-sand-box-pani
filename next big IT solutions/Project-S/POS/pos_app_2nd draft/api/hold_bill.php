<?php
// api/hold_bill.php
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!$data) {
    echo json_encode(['success'=>false,'message'=>'Invalid JSON']);
    exit;
}
try {
    $name = trim($data['name'] ?? null);
    $bill = $data['bill'] ?? [];
    $total = $data['total'] ?? 0;

    $stmt = $pdo->prepare("INSERT INTO held_bills (name, data, total) VALUES (?, ?, ?)");
    $stmt->execute([$name, json_encode($bill), $total]);
    echo json_encode(['success'=>true,'id'=>$pdo->lastInsertId()]);
} catch (Exception $e) {
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}
