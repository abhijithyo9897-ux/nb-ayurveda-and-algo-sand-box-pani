<?php
// api/get_items.php
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';

$category = $_GET['category'] ?? null;
$search = $_GET['search'] ?? null;

try {
    $sql = "SELECT id, code, category, name, price, image_path, description FROM stock";
    $clauses = [];
    $params = [];

    if ($category) {
        $clauses[] = "category = ?";
        $params[] = $category;
    }

    if ($search) {
        $clauses[] = "(code LIKE ? OR name LIKE ?)";
        $params[] = '%' . $search . '%';
        $params[] = '%' . $search . '%';
    }

    if ($clauses) $sql .= ' WHERE ' . implode(' AND ', $clauses);
    $sql .= ' ORDER BY name ASC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $items = $stmt->fetchAll();

    echo json_encode(['success' => true, 'items' => $items]);
} catch (Exception $e) {
    echo json_encode(['success'=>false, 'message'=>$e->getMessage()]);
}
