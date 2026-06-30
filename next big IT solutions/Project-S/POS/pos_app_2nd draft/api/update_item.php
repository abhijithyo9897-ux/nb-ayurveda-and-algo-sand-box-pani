<?php
// api/update_item.php
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';

try {
    // Accept both form fields and file
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $category = trim($_POST['category'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $code = trim($_POST['code'] ?? '');
    $price = trim($_POST['price'] ?? '0');
    $description = trim($_POST['description'] ?? '');

    if (!$id) throw new Exception('Missing id');
    if ($category === '' || $name === '' || $price === '') throw new Exception('Category, name and price required');

    // handle optional image
    $image_path = null;
    if (!empty($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) throw new Exception('Image upload error code: ' . $_FILES['image']['error']);

        // detect mime
        if (function_exists('mime_content_type')) $mime = mime_content_type($_FILES['image']['tmp_name']);
        else { $fi = finfo_open(FILEINFO_MIME_TYPE); $mime = finfo_file($fi, $_FILES['image']['tmp_name']); finfo_close($fi); }

        $allowed = ['image/png','image/jpeg','image/jpg','image/gif'];
        if (!in_array($mime, $allowed)) throw new Exception('Invalid image type');

        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $safe = preg_replace('/[^a-zA-Z0-9-_\.]/','', pathinfo($_FILES['image']['name'], PATHINFO_FILENAME));
        $newName = $safe . '_' . time() . '_' . rand(100,999) . '.' . $ext;

        $targetDir = __DIR__ . '/../uploads/';
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);

        $targetPath = $targetDir . $newName;
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) throw new Exception('Failed to move uploaded image');

        $image_path = 'uploads/' . $newName;

        // remove old image
        $stmtOld = $pdo->prepare("SELECT image_path FROM stock WHERE id = ?");
        $stmtOld->execute([$id]);
        $old = $stmtOld->fetch();
        if ($old && !empty($old['image_path'])) {
            $oldPath = __DIR__ . '/../' . $old['image_path'];
            if (file_exists($oldPath)) @unlink($oldPath);
        }
    }

    // build update query
    if ($image_path) {
        $stmt = $pdo->prepare("UPDATE stock SET code = ?, category = ?, name = ?, price = ?, description = ?, image_path = ? WHERE id = ?");
        $stmt->execute([$code, $category, $name, $price, $description, $image_path, $id]);
    } else {
        $stmt = $pdo->prepare("UPDATE stock SET code = ?, category = ?, name = ?, price = ?, description = ? WHERE id = ?");
        $stmt->execute([$code, $category, $name, $price, $description, $id]);
    }

    echo json_encode(['success'=>true, 'message'=>'Updated']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success'=>false, 'message'=>$e->getMessage()]);
}
