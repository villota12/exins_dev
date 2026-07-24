<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST['product_id'];
    $product_name = trim($_POST['product_name']);
    $category_id = $_POST['category_id'];
    $bale_id = $_POST['bale_id'];
    $quantity = $_POST['quantity'];
    $description = trim($_POST['description']);
    $image_path = $_POST['old_image']; // Preserve old image by default

    // Process new uploaded file if provided
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        $upload_dir_sys = $_SERVER['DOCUMENT_ROOT'] . '/EXINS/uploads/';
        $file_extension = pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION);
        $unique_name = time() . '_' . mt_rand(1000, 9999) . '.' . $file_extension;

        $target_sys_path = $upload_dir_sys . $unique_name;

        if (move_uploaded_file($_FILES['product_image']['tmp_name'], $target_sys_path)) {
            // Delete old file if it exists physically
            if (!empty($old_image) && file_exists($_SERVER['DOCUMENT_ROOT'] . $old_image)) {
                @unlink($_SERVER['DOCUMENT_ROOT'] . $old_image);
            }
            $image_path = '/EXINS/uploads/' . $unique_name;
        }
    }

    $stmt = $conn->prepare("UPDATE products SET product_name = ?, category_id = ?, bale_id = ?, quantity = ?, image_path = ?, description = ? WHERE product_id = ?");
    $stmt->bind_param("siiissi", $product_name, $category_id, $bale_id, $quantity, $image_path, $description, $product_id);

    if ($stmt->execute()) {
        header("Location: management_product.php?status=updated");
        exit();
    } else {
        echo "Update Error: " . $stmt->error;
    }

    $stmt->close();
}
$conn->close();
?>