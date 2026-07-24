<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

// STEP 1: Handle final form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'confirm_purchase') {

    $pid = intval($_POST['pid']);
    $purchase_qty = intval($_POST['qty']);
    $customer_name = trim($_POST['customer_name']);
    $total_amount = floatval($_POST['amount']);
    $transaction_type = $_POST['transaction_type'];
    $remarks = trim($_POST['remarks']);

    // Get current stock
    $stmt = $conn->prepare("SELECT product_name, quantity FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $pid);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($product = $result->fetch_assoc()) {

        $current_stock = $product['quantity'];
        $new_stock = $current_stock;

        // Determine new stock
        if ($transaction_type == "Sold" || $transaction_type == "Damaged" || $transaction_type == "Lost") {

            if ($current_stock < $purchase_qty) {
                echo "<h2 style='color:red;'>Error: Not enough stock available!</h2>";
                echo "<a href='shop.php'>Return to Shop</a>";
                exit;
            }

            $new_stock = $current_stock - $purchase_qty;

        } elseif ($transaction_type == "Returned") {

            $new_stock = $current_stock + $purchase_qty;
        }

        // Update stock
        $update_stmt = $conn->prepare("UPDATE products SET quantity=? WHERE product_id=?");
        $update_stmt->bind_param("ii", $new_stock, $pid);
        $update_stmt->execute();
        $update_stmt->close();

        // Insert transaction
        $trans_stmt = $conn->prepare("
            INSERT INTO transactions
            (
                customer_name,
                product_id,
                quantity,
                amount,
                transaction_type,
                remarks,
                transaction_date
            )
            VALUES
            (?, ?, ?, ?, ?, ?, NOW())
        ");

        $trans_stmt->bind_param(
            "siidss",
            $customer_name,
            $pid,
            $purchase_qty,
            $total_amount,
            $transaction_type,
            $remarks
        );

        if ($trans_stmt->execute()) {

            echo "
            <div style='
                background:#151413;
                color:#EAE0D5;
                padding:40px;
                border-radius:20px;
                text-align:center;
                font-family:sans-serif;
                max-width:600px;
                margin:40px auto;
            '>

            <h2 style='color:#C6AC8E;'>Transaction Successful!</h2>

            <p><strong>Customer:</strong> " . htmlspecialchars($customer_name) . "</p>

            <p><strong>Product:</strong> " . htmlspecialchars($product['product_name']) . "</p>

            <p><strong>Transaction:</strong> " . htmlspecialchars($transaction_type) . "</p>

            <p><strong>Quantity:</strong> {$purchase_qty}</p>

            <p><strong>Total Amount:</strong> $" . number_format($total_amount, 2) . "</p>

            <p><strong>Remaining Stock:</strong> {$new_stock}</p>";

            if (!empty($remarks)) {
                echo "<p><strong>Remarks:</strong> " . htmlspecialchars($remarks) . "</p>";
            }

            echo "
            <br>

            <a href='shop.php'
            style='
                background:#C6AC8E;
                color:#0A0908;
                padding:12px 25px;
                border-radius:30px;
                text-decoration:none;
                font-weight:bold;
            '>
            Return to Shop
            </a>

            </div>";

        } else {

            echo "Error recording transaction: " . $conn->error;
        }

        $trans_stmt->close();
    }

    $stmt->close();
    $conn->close();
    exit;
}

// Display checkout form
$pid = isset($_POST['pid']) ? $_POST['pid'] : '';
$pname = isset($_POST['pname']) ? $_POST['pname'] : '';
$price = isset($_POST['price']) ? $_POST['price'] : '0.00';
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Checkout</title>

    <link rel="stylesheet" href="../styles/checkout.css">
</head>

<body>

    <form action="checkout.php" method="POST" id="checkoutForm">

        <input type="hidden" name="action" value="confirm_purchase">

        <input type="hidden" name="pid" value="<?php echo htmlspecialchars($pid); ?>">

        <input type="hidden" name="pname" value="<?php echo htmlspecialchars($pname); ?>">

        <p><strong>Product:</strong> <?php echo htmlspecialchars($pname); ?></p>

        <label>Customer Name:</label><br>

        <input type="text" name="customer_name" required placeholder="Enter customer name">

        <br><br>

        <label>Quantity:</label><br>

        <input type="number" name="qty" id="qty" value="1" min="1" oninput="calculateTotal()">

        <br><br>

        <label>Transaction Type:</label><br>

        <select name="transaction_type" id="transactionType">

            <option value="Sold" selected>Sold</option>

            <option value="Returned">Returned</option>

            <option value="Damaged">Damaged</option>

            <option value="Lost">Lost</option>

        </select>

        <br><br>

        <label>Price Per Unit:</label><br>

        <input type="number" step="0.01" id="pricePerUnit" value="<?php echo htmlspecialchars($price); ?>"
            oninput="calculateTotal()">

        <br><br>

        <label><strong>Total Amount:</strong></label><br>

        <input type="number" step="0.01" name="amount" id="totalAmount" readonly>

        <br><br>

        <label>Amount Tendered:</label><br>

        <input type="number" step="0.01" id="tendered" oninput="calculateChange()">

        <br><br>

        <label><strong>Change:</strong></label>

        <h2 id="changeDisplay">0.00</h2>

        <label>Remarks:</label><br>

        <textarea name="remarks" rows="4" placeholder="Optional remarks"></textarea>

        <br><br>

        <div id="submitorcancel">

            <input type="submit" id="submit" value="Confirm Transaction">

        </div>

    </form>

    <script>

        window.onload = function () {

            calculateTotal();

        };

        function calculateTotal() {

            const qty = parseFloat(document.getElementById('qty').value) || 0;

            const price = parseFloat(document.getElementById('pricePerUnit').value) || 0;

            const total = qty * price;

            document.getElementById('totalAmount').value = total.toFixed(2);

            calculateChange();

        }

        function calculateChange() {

            const total = parseFloat(document.getElementById('totalAmount').value) || 0;

            const tendered = parseFloat(document.getElementById('tendered').value) || 0;

            const change = tendered - total;

            const display = document.getElementById('changeDisplay');

            display.innerHTML = change.toFixed(2);

            display.style.color = (change < 0) ? "red" : "#C6AC8E";

        }

    </script>

</body>

</html>