<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare and execute the delete query
    $stmt = $conn->prepare("DELETE FROM product_category WHERE ID = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Redirect back with a success message
        header("Location: management_Category.php?status=deleted");
    } else {
        echo "Error deleting record: " . $conn->error;
    }

    $stmt->close();
}
$conn->close();
?>