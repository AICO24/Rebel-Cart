<?php
require_once '../config/database.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? 0;
    $stock = $_POST['stock'] ?? 0;
    $category = trim($_POST['category'] ?? 'Uncategorized');

    if (empty($name) || empty($description) || $price <= 0 || $stock < 0 || empty($category)) {
        $_SESSION['error'] = "Please fill all fields correctly.";
        header("Location: ../../frontend/add-product.php");
        exit();
    }

    $image_url = 'placeholder-1.jpg'; // fallback
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        // Strict File Type Validation (Security against disguised PHP shells)
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = @finfo_file($finfo, $_FILES['image']['tmp_name']);
        finfo_close($finfo);

        $allowed_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        if (in_array($ext, $allowed_exts) && in_array($mime, $allowed_mimes)) {
            $new_name = bin2hex(random_bytes(16)) . '.' . $ext;
            $destination = '../../frontend/uploads/' . $new_name;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                $image_url = $new_name;
            }
            else {
                $_SESSION['error'] = "Failed to upload image.";
                header("Location: ../../frontend/add-product.php");
                exit();
            }
        }
        else {
            $_SESSION['error'] = "Invalid image format.";
            header("Location: ../../frontend/add-product.php");
            exit();
        }
    }
    else {
        $_SESSION['error'] = "Image is required.";
        header("Location: ../../frontend/add-product.php");
        exit();
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, stock, category, image_url) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $description, $price, $stock, $category, $image_url]);

        $_SESSION['success'] = "Product added successfully!";
        header("Location: ../../frontend/products.php");
        exit();
    }
    catch (PDOException $e) {
        $_SESSION['error'] = "Database error occurred.";
        header("Location: ../../frontend/add-product.php");
        exit();
    }
}
