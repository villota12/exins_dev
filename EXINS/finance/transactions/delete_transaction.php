<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Transaction ID.");
}

$id = intval($_GET['id']);

// Delete the transaction
$stmt = $conn->prepare("DELETE FROM transactions WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: transactions.php?deleted=1");
    exit;
} else {
    echo "Error deleting transaction: " . $conn->error;
}

$stmt->close();
$conn->close();
?>