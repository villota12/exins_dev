<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = intval($_POST['id']);
    $customer_name = trim($_POST['customer_name']);
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    $amount = floatval($_POST['amount']);
    $transaction_type = $_POST['transaction_type'];
    $remarks = trim($_POST['remarks']);
    $transaction_date = $_POST['transaction_date'];

    $stmt = $conn->prepare("
        UPDATE transactions
        SET
            customer_name = ?,
            product_id = ?,
            quantity = ?,
            amount = ?,
            transaction_type = ?,
            remarks = ?,
            transaction_date = ?
        WHERE id = ?
    ");

    $stmt->bind_param(
        "siidsssi",
        $customer_name,
        $product_id,
        $quantity,
        $amount,
        $transaction_type,
        $remarks,
        $transaction_date,
        $id
    );

    if ($stmt->execute()) {

        header("Location: transactions.php?updated=1");
        exit;

    } else {

        echo "Error updating transaction: " . $conn->error;

    }

    $stmt->close();
}

$conn->close();
?>