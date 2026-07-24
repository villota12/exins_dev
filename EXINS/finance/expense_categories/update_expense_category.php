<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $new_name = $_POST['new_name'];

    $stmt = $conn->prepare("UPDATE expense_category SET CATEGORY_NAME = ? WHERE ID = ?");
    $stmt->bind_param("si", $new_name, $id);

    if ($stmt->execute()) {
        header("Location: management_expense_category.php?status=updated");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>