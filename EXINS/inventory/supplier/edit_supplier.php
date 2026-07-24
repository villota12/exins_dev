<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("SELECT * FROM suppliers WHERE supplier_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$supplier = $result->fetch_assoc();

if (!$supplier) {
    die("Supplier not found.");
}
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Supplier</title>
    <link rel="stylesheet" href="../../form.css">
    <link rel="stylesheet" href="../../database.css">
</head>

<body>
    <form action="update_supplier.php" method="POST">
        <p>Edit Supplier Form</p>
        <input type="hidden" name="supplier_id" value="<?php echo $supplier['supplier_id']; ?>">

        <!-- SUPPLIER NAME -->
        <label for="supplier_name">Supplier Name:</label><br>
        <input type="text" id="supplier_name" name="supplier_name"
            value="<?php echo htmlspecialchars($supplier['supplier_name']); ?>" required><br>

        <!-- CONTACT PERSON -->
        <label for="contact_person">Contact Person:</label><br>
        <input type="text" id="contact_person" name="contact_person"
            value="<?php echo htmlspecialchars($supplier['contact_person']); ?>" required><br>

        <!-- PHONE -->
        <label for="phone">Phone:</label><br>
        <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($supplier['phone']); ?>"
            required><br>

        <!-- EMAIL -->
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($supplier['email']); ?>"
            required><br>

        <!-- ADDRESS -->
        <label for="address">Address:</label><br>
        <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($supplier['address']); ?>"
            required><br>

        <div id="submitorcancel">
            <input type="submit" value="UPDATE" id="submit">
            <a href="supplier_management.php" id="reset"
                style="text-decoration: none; display: inline-block; text-align: center; line-height: normal;">CANCEL</a>
        </div>
    </form>
</body>

</html>