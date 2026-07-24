<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

// Fetch expense categories for the dropdown
$category_query = "SELECT ID, CATEGORY_NAME FROM expense_category";
$category_result = $conn->query($category_query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Management</title>
    <link rel="stylesheet" href="../../styles/form.css">
    <link rel="stylesheet" href="../../styles/database.css">
</head>

<body>
    <form action="process_expense.php" enctype="multipart/form-data" method="POST">
        <p>Expense Management Form</p>

        <!-- EXPENSE CATEGORY -->
        <label for="expense_category">Expense Category:</label><br>
        <select name="expense_category" id="expense_category" required>
            <option value="">Select an Expense Category</option>
            <?php
            if ($category_result && $category_result->num_rows > 0) {
                while ($row = $category_result->fetch_assoc()) {
                    echo "<option value='" . $row['ID'] . "'>" . $row['CATEGORY_NAME'] . "</option>";
                }
            }
            ?>
        </select><br>

        <!-- DATE (Automatic current date, editable) -->
        <label for="expense_date">Date:</label><br>
        <input type="date" id="expense_date" name="expense_date" value="<?php echo date('Y-m-d'); ?>" required><br>

        <!-- AMOUNT -->
        <label for="amount">Amount:</label><br>
        <input type="number" step="0.01" name="amount" id="amount" required><br>

        <!-- RECEIPT IMAGE (Optional) -->
        <label for="myfile">Receipt Image (Optional):</label><br>
        <input type="file" id="myfile" name="myfile"><br>

        <!-- DESCRIPTION (Optional) -->
        <label for="description">Description (Optional):</label><br>
        <input type="text" id="description" name="description"><br>

        <div id="submitorcancel">
            <input type="submit" value="SUBMIT" id="submit">
            <input type="reset" value="CANCEL" id="reset">
        </div>
    </form>

    <hr>

    <h3>Expense Database</h3>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Category</th>
            <th>Date</th>
            <th>Amount</th>
            <th>Receipt</th>
            <th>Description</th>
            <th>Action</th>
        </tr>
        <?php
        // Join with expense_category to display category name instead of ID number
        $query = "SELECT e.id, ec.CATEGORY_NAME, e.expense_date, e.amount, e.image_path, e.description 
                  FROM expenses e 
                  LEFT JOIN expense_category ec ON e.category_id = ec.ID";
        $result = $conn->query($query);

        while ($row = $result->fetch_assoc()) {
            $imgPath = $row['image_path'];
            $receiptDisplay = !empty($imgPath) ? "<img src='{$imgPath}' width='100' height='100' alt='Receipt'>" : "No Image";

            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['CATEGORY_NAME']}</td>
                    <td>{$row['expense_date']}</td>
                    <td>{$row['amount']}</td>
                    <td>{$receiptDisplay}</td>
                    <td>{$row['description']}</td>
                    <td>
                        <a href='edit_expense.php?id={$row['id']}'>Edit</a> | 
                        <a href='delete_expense.php?id={$row['id']}' onclick='return confirm(\"Are you sure you want to delete this expense?\")'>Delete</a>
                    </td>
                </tr>";
        }
        $conn->close();
        ?>
    </table>
</body>

</html>