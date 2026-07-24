<?php

include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

$id = $_GET['id'];

// Changed ID to lowercase id to match your database schema
$stmt = $conn->prepare("SELECT * FROM bales WHERE id = ?");

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

$row = $result->fetch_assoc();

?>

<link rel="stylesheet" href="../../form.css">

<form action="update_bale.php" method="POST">

    <!-- Also changed $row['ID'] to lowercase $row['id'] -->
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

    <label>Bale Name</label><br>

    <input type="text" name="bale_name" value="<?php echo $row['bale_name']; ?>" required><br><br>

    <label>Quantity</label><br>

    <input type="number" name="b_quantity" value="<?php echo $row['b_quantity']; ?>" required><br><br>

    <label>Total Bale Price</label><br>

    <input type="number" step="0.01" name="b_price" value="<?php echo $row['b_price']; ?>" required><br><br>

    <input type="submit" value="UPDATE">

</form>