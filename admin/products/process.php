<?php
require_once '../../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../auth/login.php");
    exit;
}

$action = $_POST['action'] ?? '';

if ($action === 'create') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $description = $_POST['description'] ?? ''; 
    $is_hero = isset($_POST['is_hero']) ? 1 : 0;
    $slogan = $_POST['slogan'] ?? '';

    $stmt = $pdo->prepare("INSERT INTO products (name, category, price, stock, description, is_hero, slogan) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $category, $price, $stock, $description, $is_hero, $slogan]);
    $productId = $pdo->lastInsertId();

    if (!empty($_FILES['product_images']['name'][0])) {
        $uploadDir = '../../assets/images/products/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        // Set gambar pertama yang diupload sebagai primary secara default
        $isFirst = true;

        foreach ($_FILES['product_images']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['product_images']['error'][$key] === 0) {
                $fileName = time() . '_' . uniqid() . '_' . basename($_FILES['product_images']['name'][$key]);
                $targetFilePath = $uploadDir . $fileName;

                if (move_uploaded_file($tmp_name, $targetFilePath)) {
                    $isPrimary = $isFirst ? 1 : 0;
                    $stmtImg = $pdo->prepare("INSERT INTO product_images (product_id, image_path, is_primary, sort_order) VALUES (?, ?, ?, ?)");
                    $stmtImg->execute([$productId, $fileName, $isPrimary, $key]);
                    $isFirst = false;
                }
            }
        }
    }

    header("Location: ../index.php");
    exit;

} elseif ($action === 'update') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $description = $_POST['description'] ?? ''; 
    $is_hero = isset($_POST['is_hero']) ? 1 : 0;
    $slogan = $_POST['slogan'] ?? '';

    $stmt = $pdo->prepare("UPDATE products SET name = ?, category = ?, price = ?, stock = ?, description = ?, is_hero = ?, slogan = ? WHERE id = ?");
    $stmt->execute([$name, $category, $price, $stock, $description, $is_hero, $slogan, $id]);

    // Proses pembaruan urutan (sort_order) dan status utama (is_primary)
    if (isset($_POST['sort_order']) && is_array($_POST['sort_order'])) {
        foreach ($_POST['sort_order'] as $imgId => $order) {
            $isPrimary = (isset($_POST['primary_image']) && $_POST['primary_image'] == $imgId) ? 1 : 0;
            $stmtImgUpdate = $pdo->prepare("UPDATE product_images SET sort_order = ?, is_primary = ? WHERE id = ?");
            $stmtImgUpdate->execute([(int)$order, $isPrimary, (int)$imgId]);
        }
    }

    if (!empty($_FILES['product_images']['name'][0])) {
        $uploadDir = '../../assets/images/products/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        // Hitung sort_order terakhir agar gambar baru ditaruh di belakang
        $stmtMax = $pdo->prepare("SELECT MAX(sort_order) FROM product_images WHERE product_id = ?");
        $stmtMax->execute([$id]);
        $maxOrder = (int)$stmtMax->fetchColumn();

        foreach ($_FILES['product_images']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['product_images']['error'][$key] === 0) {
                $fileName = time() . '_' . uniqid() . '_' . basename($_FILES['product_images']['name'][$key]);
                $targetFilePath = $uploadDir . $fileName;

                if (move_uploaded_file($tmp_name, $targetFilePath)) {
                    $maxOrder++;
                    $stmtImg = $pdo->prepare("INSERT INTO product_images (product_id, image_path, is_primary, sort_order) VALUES (?, ?, 0, ?)");
                    $stmtImg->execute([$id, $fileName, $maxOrder]);
                }
            }
        }
    }

    header("Location: edit.php?id=" . $id);
    exit;
}