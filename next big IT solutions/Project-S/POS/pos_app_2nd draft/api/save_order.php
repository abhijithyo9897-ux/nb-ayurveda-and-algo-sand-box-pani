<?php
// api/save_order.php
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!$data) {
    echo json_encode(['success'=>false,'message'=>'Invalid JSON']);
    exit;
}

try {
    $pdo->beginTransaction();

    $order_no = $data['orderNo'] ?? 'ORD'.time();
    $type = $data['type'] ?? 'Takeaway';
    $table_name = $data['table'] ?? null;
    $total = $data['total'] ?? 0;
    $cash = $data['cash'] ?? 0;
    $balance = $data['balance'] ?? 0;
    $items = $data['items'] ?? [];

    $stmt = $pdo->prepare("INSERT INTO orders (order_no, type, table_name, total, cash, balance) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$order_no, $type, $table_name, $total, $cash, $balance]);
    $orderId = $pdo->lastInsertId();

    $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, stock_id, name, price, qty, line_total) VALUES (?, ?, ?, ?, ?, ?)");
    foreach($items as $it) {
        $line = $it['price'] * $it['qty'];
        $stmtItem->execute([$orderId, $it['id'] ?? null, $it['name'], $it['price'], $it['qty'], $line]);
    }

    $pdo->commit();
    echo json_encode(['success'=>true,'orderId'=>$orderId,'order_no'=>$order_no]);
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}
