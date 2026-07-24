<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

$id = $_GET['id'];

// Fetch the existing expense data
$stmt = $conn->prepare("SELECT * FROM expenses WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$expense = $result->fetch_assoc();
$stmt->close();

// Fetch expense categories for dropdown
$category_query = "SELECT ID, CATEGORY_NAME FROM expense_category";
$category_result = $conn->query($category_query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Expense</title>
    <link rel="stylesheet" href="../../form.css">
</head>

<body>
    <form action="update_expense.php" enctype="multipart/form-data" method="POST">
        <input type="hidden" name="id" value="<?php echo $expense['id']; ?>">
        <input type="hidden" name="old_image" value="<?php echo $expense['image_path']; ?>">

        <p>Edit Expense Form</p>

        <label for="expense_category">Expense Category:</label><br>
        <select name="expense_category" id="expense_category" required>
            <?php
            while ($row = $category_result->fetch_assoc()) {
                $selected = ($row['ID'] == $expense['category_id']) ? "selected" : "";
                echo "<option value='" . $row['ID'] . "' {$selected}>" . $row['CATEGORY_NAME'] . "</option>";
            }
            ?>
        </select><br>

        <label for="expense_date">Date:</label><br>
        <input type="date" id="expense_date" name="expense_date" value="<?php echo $expense['expense_date']; ?>"
            required><br>

        <label for="amount">Amount:</label><br>
        <input type="number" step="0.01" name="amount" id="amount" value="<?php echo $expense['amount']; ?>"
            required><br>

        <label for="myfile">New Receipt Image (Optional):</label><br>
        <input type="file" id="myfile" name="myfile"><br>
        <?php if (!empty($expense['image_path'])): ?>
            <p>Current Receipt:</p>
            <img src="<?php echo $expense['image_path']; ?>" width="100" height="100"><br>
        <?php endif; ?>

        <label for="description">Description (Optional):</label><br>
        <input type="text" id="description" name="description" value="<?php echo $expense['description']; ?>"><br>

        <div id="submitorcancel">
            <input type="submit" value="UPDATE" id="submit">
            <a href="management_expense.php">Cancel</a>
        </div>
    </form>
</body>

</html>
<?php $conn->close(); ?>