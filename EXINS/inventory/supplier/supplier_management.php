<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';
$result = $conn->query("SELECT * FROM suppliers ORDER BY supplier_id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier Management</title>
    <link rel="stylesheet" href="../../styles/form.css">
    <link rel="stylesheet" href="../../styles/database.css">
</head>

<body>
    <form action="process_supplier.php" method="POST">
        <p>Supplier Management Form</p>

        <!-- SUPPLIER NAME -->
        <label for="supplier_name">Supplier Name:</label><br>
        <input type="text" id="supplier_name" name="supplier_name" required><br>

        <!-- CONTACT PERSON -->
        <label for="contact_person">Contact Person:</label><br>
        <input type="text" id="contact_person" name="contact_person" required><br>

        <!-- PHONE -->
        <label for="phone">Phone:</label><br>
        <input type="text" id="phone" name="phone" required><br>

        <!-- EMAIL -->
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br>

        <!-- ADDRESS -->
        <label for="address">Address:</label><br>
        <input type="text" id="address" name="address" required><br>

        <div id="submitorcancel">
            <input type="submit" value="SUBMIT" id="submit">
            <input type="reset" value="CANCEL" id="reset">
        </div>
    </form>

    <h3>Supplier Database</h3>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Supplier Name</th>
            <th>Contact Person</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Address</th>
            <th>Action</th>
        </tr>
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['supplier_id']}</td>
                        <td>" . htmlspecialchars($row['supplier_name']) . "</td>
                        <td>" . htmlspecialchars($row['contact_person']) . "</td>
                        <td>" . htmlspecialchars($row['phone']) . "</td>
                        <td>" . htmlspecialchars($row['email']) . "</td>
                        <td>" . htmlspecialchars($row['address']) . "</td>
                        <td>
                            <a href='edit_supplier.php?id={$row['supplier_id']}'>Edit</a> | 
                            <a href='delete_supplier.php?id={$row['supplier_id']}' onclick='return confirm(\"Are you sure you want to delete this supplier?\")'>Delete</a>
                        </td>
                    </tr>";
            }
        }
        $conn->close();
        ?>
    </table>
</body>

</html>