<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // 1. Insert the transaction into your main database
    $stmt = $conn->prepare("
        INSERT INTO transactions
        (customer_name, product_id, quantity, amount)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "siid",
        $_POST['customer_name'],
        $_POST['pid'],
        $_POST['qty'],
        $_POST['amount']
    );

    if ($stmt->execute()) {
        $stmt->close();

        // 2. Set default category safely to prevent any database column errors
        $productCategory = 'General';

        // 3. Trigger Flask forecast generation and send payload
        $payload = json_encode([
            'product_id' => $_POST['pid'],
            'category' => $productCategory,
            'quantity_sold' => $_POST['qty']
        ]);

        $ch = curl_init("http://127.0.0.1:5000/predict-all");

        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Content-Length: ' . strlen($payload)
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            error_log("cURL Error: " . curl_error($ch));
        }

        curl_close($ch);

        echo "Transaction successful and forecast updated!";

    } else {
        echo "Error: " . $stmt->error;
        $stmt->close();
    }
}

$conn->close();
?>