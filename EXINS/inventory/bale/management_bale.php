<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bale Management</title>

    <link rel="stylesheet" href="../../styles/form.css">
    <link rel="stylesheet" href="../../styles/database.css">
</head>

<body>

    <form action="process_Bale.php" method="POST">

        <h1>Bale Management</h1>

        <label for="bale_name">Bale Name</label><br>
        <input type="text" id="bale_name" name="bale_name" required><br><br>

        <label for="b_quantity">Quantity</label><br>
        <input type="number" id="b_quantity" name="b_quantity" min="1" required><br><br>

        <label for="b_price">Total Bale Price</label><br>
        <input type="number" id="b_price" name="b_price" step="0.01" min="0" required><br><br>

        <div id="submitorcancel">
            <input type="submit" value="SUBMIT" id="submit">
            <input type="reset" value="CANCEL" id="reset">
        </div>

    </form>

    <h2>Bale Database</h2>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Bale Name</th>
            <th>Quantity</th>
            <th>Total Price</th>
            <th>Price Per Piece</th>
            <th>Action</th>
        </tr>

        <?php

        $sql = "SELECT * FROM bales ORDER BY id DESC";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {

                echo "<tr>

                <td>{$row['id']}</td>

                <td>{$row['bale_name']}</td>

                <td>{$row['b_quantity']}</td>

                <td>₱" . number_format($row['b_price'], 2) . "</td>

                <td>₱" . number_format($row['price_per_piece'], 2) . "</td>

                <td>

                    <a href='edit_bale.php?id={$row['id']}'>Edit</a> |

                    <a href='delete_bale.php?id={$row['id']}' onclick='return confirm(\"Are you sure you want to delete this bale?\")'>Delete</a>

                </td>

              </tr>";
            }

        } else {

            echo "<tr>
            <td colspan='6'>No bales found.</td>
          </tr>";

        }

        $conn->close();

        ?>

    </table>

</body>

</html>