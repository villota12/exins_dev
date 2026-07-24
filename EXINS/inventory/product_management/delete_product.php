<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

if (isset($_GET['id'])) {
    $product_id = $_GET['id'];

    // Fetch and remove physical image file from storage
    $stmt_img = $conn->prepare("SELECT image_path FROM products WHERE product_id = ?");
    $stmt_img->bind_param("i", $product_id);
    $stmt_img->execute();
    $res = $stmt_img->get_result();

    if ($row = $res->fetch_assoc()) {
        $file_sys_path = $_SERVER['DOCUMENT_ROOT'] . $row['image_path'];
        if (!empty($row['image_path']) && file_exists($file_sys_path)) {
            @unlink($file_sys_path);
        }
    }
    $stmt_img->close();

    // Delete database entry
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);

    if ($stmt->execute()) {
        header("Location: management_product.php?status=deleted");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }

    $stmt->close();
}
$conn->close();
?>