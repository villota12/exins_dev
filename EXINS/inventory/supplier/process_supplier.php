<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("INSERT INTO suppliers (supplier_name, contact_person, phone, email, address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $_POST['supplier_name'], $_POST['contact_person'], $_POST['phone'], $_POST['email'], $_POST['address']);

    if ($stmt->execute()) {
        header("Location: supplier_management.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
$conn->close();
?>