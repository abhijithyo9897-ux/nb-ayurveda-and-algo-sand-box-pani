<?php
// api/get_categories.php
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';

try {
    $stmt = $pdo->query("SELECT DISTINCT category FROM stock ORDER BY category ASC");
    $cats = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo json_encode(['success' => true, 'categories' => $cats]);
} catch (Exception $e) {
    echo json_encode(['success'=>false, 'message'=>$e->getMessage()]);
}
