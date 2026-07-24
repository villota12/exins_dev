<?php

include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM bales WHERE ID=?");

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: management_Bale.php?status=deleted");
    } else {
        echo $stmt->error;
    }

    $stmt->close();

}

$conn->close();

?>