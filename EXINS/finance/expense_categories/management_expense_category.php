<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Categories</title>
    <link rel="stylesheet" href="../../styles/form.css">
    <link rel="stylesheet" href="../../styles/database.css">
</head>

<body>
    <form action="process_expense_category.php" method="POST">
        <h1>Expense Category</h1>

        <!-- EXPENSE CATEGORY -->
        <label for="expense_category">Expense Category Name: </label>
        <input type="text" id="expense_category" name="expense_category" required>

        <!-- SUBMIT OR CANCEL -->
        <div id="submitorcancel">
            <input type="submit" value="SUBMIT" id="submit">
            <input type="reset" value="CANCEL" id="reset">
        </div>
    </form>

    <hr>

    <h3>Expense Categories Database</h3>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Category Name</th>
            <th>Action</th>
        </tr>
        <?php
        $result = $conn->query("SELECT ID, CATEGORY_NAME FROM expense_category");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['ID']}</td>
                <td>{$row['CATEGORY_NAME']}</td>
                <td>
                    <a href='edit_expense_category.php?id={$row['ID']}'>Edit</a> | 
                    <a href='delete_expense_category.php?id={$row['ID']}' onclick='return confirm(\"Are you sure you want to delete this?\")'>Delete</a>
                </td>
            </tr>";
        }
        $conn->close();
        ?>
    </table>
</body>

</html>