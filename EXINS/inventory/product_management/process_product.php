<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = trim($_POST['product_name']);
    $category_id = $_POST['category_id'];
    $bale_id = $_POST['bale_id'];
    $quantity = $_POST['quantity'];
    $description = trim($_POST['description']);
    $image_path = "";

    // Handle Upload Directory using Absolute Server Paths
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        $upload_dir_sys = $_SERVER['DOCUMENT_ROOT'] . '/EXINS/uploads/';

        if (!is_dir($upload_dir_sys)) {
            mkdir($upload_dir_sys, 0777, true);
        }

        $file_extension = pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION);
        $unique_name = time() . '_' . mt_rand(1000, 9999) . '.' . $file_extension;

        $target_sys_path = $upload_dir_sys . $unique_name;

        if (move_uploaded_file($_FILES['product_image']['tmp_name'], $target_sys_path)) {
            // Web-accessible URL path saved to DB
            $image_path = '/EXINS/uploads/' . $unique_name;
        }
    }

    $stmt = $conn->prepare("INSERT INTO products (product_name, category_id, bale_id, quantity, image_path, description) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("siiiss", $product_name, $category_id, $bale_id, $quantity, $image_path, $description);

    if ($stmt->execute()) {
        header("Location: management_product.php?status=success");
        exit();
    } else {
        echo "Database Error: " . $stmt->error;
    }

    $stmt->close();
}
$conn->close();
?>