<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Transaction ID.");
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM transactions WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Transaction not found.");
}

$row = $result->fetch_assoc();

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Transaction</title>

    <link rel="stylesheet" href="../database.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        .container {
            width: 500px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, .15);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
        }

        .btn-save {
            background: green;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            cursor: pointer;
            border-radius: 6px;
            font-size: 16px;
        }

        .btn-save:hover {
            background: darkgreen;
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #333;
        }
    </style>

</head>

<body>

    <div class="container">

        <h2>Edit Transaction</h2>

        <form action="update_transaction.php" method="POST">

            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

            <label>Customer Name</label>

            <input type="text" name="customer_name" required
                value="<?php echo htmlspecialchars($row['customer_name']); ?>">

            <label>Product ID</label>

            <input type="number" name="product_id" required value="<?php echo $row['product_id']; ?>">

            <label>Quantity</label>

            <input type="number" name="quantity" required min="1" value="<?php echo $row['quantity']; ?>">

            <label>Amount</label>

            <input type="number" step="0.01" name="amount" required value="<?php echo $row['amount']; ?>">

            <label>Transaction Type</label>

            <select name="transaction_type">

                <option value="Sold" <?php if ($row['transaction_type'] == "Sold")
                    echo "selected"; ?>>
                    Sold
                </option>

                <option value="Returned" <?php if ($row['transaction_type'] == "Returned")
                    echo "selected"; ?>>
                    Returned
                </option>

                <option value="Damaged" <?php if ($row['transaction_type'] == "Damaged")
                    echo "selected"; ?>>
                    Damaged
                </option>

                <option value="Lost" <?php if ($row['transaction_type'] == "Lost")
                    echo "selected"; ?>>
                    Lost
                </option>

            </select>

            <label>Remarks</label>

            <textarea name="remarks" rows="4"><?php echo htmlspecialchars($row['remarks']); ?></textarea>

            <label>Transaction Date</label>

            <input type="datetime-local" name="transaction_date"
                value="<?php echo date('Y-m-d\TH:i', strtotime($row['transaction_date'])); ?>">

            <button type="submit" class="btn-save">
                Update Transaction
            </button>

        </form>

        <a href="transactions.php" class="btn-back">
            ← Back to Transactions
        </a>

    </div>

</body>

</html>