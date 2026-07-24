<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

// Collect filter values
$search_id = isset($_GET['id']) ? $conn->real_escape_string($_GET['id']) : '';
$search_customer = isset($_GET['customer']) ? $conn->real_escape_string($_GET['customer']) : '';
$search_pid = isset($_GET['pid']) ? $conn->real_escape_string($_GET['pid']) : '';
$search_qty = isset($_GET['qty']) ? $conn->real_escape_string($_GET['qty']) : '';
$search_amount = isset($_GET['amount']) ? $conn->real_escape_string($_GET['amount']) : '';
$search_type = isset($_GET['type']) ? $conn->real_escape_string($_GET['type']) : '';
$search_date = isset($_GET['date']) ? $conn->real_escape_string($_GET['date']) : '';

// Build query
$sql = "SELECT * FROM transactions WHERE 1=1";

if (!empty($search_id))
    $sql .= " AND id='$search_id'";

if (!empty($search_customer))
    $sql .= " AND customer_name LIKE '%$search_customer%'";

if (!empty($search_pid))
    $sql .= " AND product_id='$search_pid'";

if (!empty($search_qty))
    $sql .= " AND quantity='$search_qty'";

if (!empty($search_amount))
    $sql .= " AND amount='$search_amount'";

if (!empty($search_type))
    $sql .= " AND transaction_type='$search_type'";

if (!empty($search_date))
    $sql .= " AND DATE(transaction_date)='$search_date'";

$sql .= " ORDER BY transaction_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Transaction History</title>
    <link rel="stylesheet" href="../database.css">

    <style>
        .filter-form {
            margin-bottom: 20px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 20px;
            border: 1px solid #ddd;
            display: inline-block;
        }

        .filter-input {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 20px;
            margin: 5px;
        }

        .filter-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            background: #403935;
            color: white;
            cursor: pointer;
        }

        .filter-btn:hover {
            background: #5a504a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }

        th {
            background: #403935;
            color: white;
        }

        .edit-btn {
            background: #007bff;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
        }

        .delete-btn {
            background: #dc3545;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
        }

        .edit-btn:hover {
            background: #0056b3;
        }

        .delete-btn:hover {
            background: #b52b3a;
        }
    </style>

</head>

<body>

    <h2>Transaction History</h2>

    <form method="GET" class="filter-form">

        <input type="text" name="id" class="filter-input" placeholder="Transaction ID"
            value="<?php echo htmlspecialchars($search_id); ?>">

        <input type="text" name="customer" class="filter-input" placeholder="Customer Name"
            value="<?php echo htmlspecialchars($search_customer); ?>">

        <input type="text" name="pid" class="filter-input" placeholder="Product ID"
            value="<?php echo htmlspecialchars($search_pid); ?>">

        <input type="text" name="qty" class="filter-input" placeholder="Quantity"
            value="<?php echo htmlspecialchars($search_qty); ?>">

        <input type="text" name="amount" class="filter-input" placeholder="Amount"
            value="<?php echo htmlspecialchars($search_amount); ?>">

        <select name="type" class="filter-input">

            <option value="">All Types</option>

            <option value="Sold" <?php if ($search_type == "Sold")
                echo "selected"; ?>>Sold</option>

            <option value="Returned" <?php if ($search_type == "Returned")
                echo "selected"; ?>>Returned</option>

            <option value="Damaged" <?php if ($search_type == "Damaged")
                echo "selected"; ?>>Damaged</option>

            <option value="Lost" <?php if ($search_type == "Lost")
                echo "selected"; ?>>Lost</option>

        </select>

        <input type="date" name="date" class="filter-input" value="<?php echo htmlspecialchars($search_date); ?>">

        <button type="submit" class="filter-btn">Filter</button>

        <a href="transactions.php">Clear</a>

    </form>

    <table>

        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Product ID</th>
            <th>Quantity</th>
            <th>Amount</th>
            <th>Transaction Type</th>
            <th>Remarks</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>

        <?php

        if ($result && $result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {

                $typeColor = "#444";

                switch ($row['transaction_type']) {

                    case "Sold":
                        $typeColor = "green";
                        break;

                    case "Returned":
                        $typeColor = "blue";
                        break;

                    case "Damaged":
                        $typeColor = "orange";
                        break;

                    case "Lost":
                        $typeColor = "red";
                        break;

                }

                echo "<tr>

<td>{$row['id']}</td>

<td>" . htmlspecialchars($row['customer_name']) . "</td>

<td>{$row['product_id']}</td>

<td>{$row['quantity']}</td>

<td>" . number_format((float) $row['amount'], 2) . "</td>

<td style='color:$typeColor;font-weight:bold;'>{$row['transaction_type']}</td>

<td>" . htmlspecialchars($row['remarks']) . "</td>

<td>{$row['transaction_date']}</td>

<td>

<a href='edit_transaction.php?id={$row['id']}' class='edit-btn'>Edit</a>

&nbsp;

<a href='delete_transaction.php?id={$row['id']}'
class='delete-btn'
onclick=\"return confirm('Are you sure you want to delete this transaction?');\">
Delete
</a>

</td>

</tr>";

            }

        } else {

            echo "<tr><td colspan='9'>No transactions found.</td></tr>";

        }

        $conn->close();

        ?>

    </table>

</body>

</html>