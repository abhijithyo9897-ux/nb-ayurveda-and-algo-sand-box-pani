<?php
// api/get_items.php
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';

$category = isset($_GET['category']) && $_GET['category'] !== '' ? $_GET['category'] : null;
$search = isset($_GET['search']) && $_GET['search'] !== '' ? $_GET['search'] : null;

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

    if ($clauses) {
        $sql .= ' WHERE ' . implode(' AND ', $clauses);
        // when filtering, order by name for easier browsing
        $sql .= ' ORDER BY name ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
    } else {
        // no filters: return all items ordered by id desc (most recent first)
        $sql .= ' ORDER BY id DESC';
        $stmt = $pdo->query($sql);
    }

    $items = $stmt->fetchAll();
    echo json_encode(['success' => true, 'items' => $items]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
