<?php
// api/delete_item.php
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';

try {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    if (!$id) throw new Exception('Invalid id');

    // fetch image path to delete file
    $stmt = $pdo->prepare("SELECT image_path FROM stock WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();

    if ($row && !empty($row['image_path'])) {
        $path = __DIR__ . '/../' . $row['image_path']; // relative path stored like "uploads/name.jpg"
        if (file_exists($path)) @unlink($path);
    }

    $del = $pdo->prepare("DELETE FROM stock WHERE id = ?");
    $del->execute([$id]);

    echo json_encode(['success'=>true, 'message'=>'Deleted']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success'=>false, 'message'=>$e->getMessage()]);
}
