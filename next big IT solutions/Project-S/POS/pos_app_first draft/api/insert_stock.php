<?php
// api/insert_stock.php
header('Content-Type: application/json');
require_once __DIR__ . '/../db.php';

try {
    $category = trim($_POST['category'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $code = trim($_POST['code'] ?? null);

    if ($category === '' || $name === '' || $price === '') {
        echo json_encode(['success' => false, 'message' => 'Category, name and price are required.']);
        exit;
    }

    $image_path = null;
    if (!empty($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['image/png', 'image/jpeg', 'image/jpg', 'image/gif'];
        $fileType = mime_content_type($_FILES['image']['tmp_name']);
        if (!in_array($fileType, $allowed)) {
            echo json_encode(['success' => false, 'message' => 'Invalid image type.']);
            exit;
        }

        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $safeName = preg_replace('/[^a-zA-Z0-9-_\.]/','', pathinfo($_FILES['image']['name'], PATHINFO_FILENAME));
        $newName = $safeName . '_' . time() . '_' . rand(100,999) . '.' . $ext;

        $targetDir = __DIR__ . '/../uploads/';
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);

        $targetPath = $targetDir . $newName;
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            echo json_encode(['success' => false, 'message' => 'Failed to move uploaded file.']);
            exit;
        }
        $image_path = 'uploads/' . $newName;
    }

    $stmt = $pdo->prepare("INSERT INTO stock (code, category, name, price, image_path, description) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$code, $category, $name, $price, $image_path, $description]);

    echo json_encode(['success' => true, 'message' => 'Item added successfully.']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success'=>false, 'message'=>$e->getMessage()]);
}
