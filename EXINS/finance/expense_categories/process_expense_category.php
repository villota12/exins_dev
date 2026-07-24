<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

// check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $expense_category = $_POST['expense_category'];

    // Use prepared statements to prevent SQL Injection
    $stmt = $conn->prepare("INSERT INTO expense_category (CATEGORY_NAME) VALUES (?)");
    $stmt->bind_param("s", $expense_category);

    if ($stmt->execute()) {
        // Redirect back to the form page after successful submission
        echo "Expense category added successfully! <br><a href='management_expense_category.php'>Go back</a>";
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>