<?php

include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];

    $bale_name = $_POST['bale_name'];

    $b_quantity = $_POST['b_quantity'];

    $b_price = $_POST['b_price'];

    $price_per_piece = 0;

    if ($b_quantity > 0) {
        $price_per_piece = $b_price / $b_quantity;
    }

    $stmt = $conn->prepare("UPDATE bales SET

    bale_name=?,

    b_quantity=?,

    b_price=?,

    price_per_piece=?

    WHERE ID=?");

    $stmt->bind_param(
        "siddi",
        $bale_name,
        $b_quantity,
        $b_price,
        $price_per_piece,
        $id
    );

    if ($stmt->execute()) {
        header("Location: management_Bale.php?status=updated");
    } else {
        echo $stmt->error;
    }

    $stmt->close();

}

$conn->close();

?>