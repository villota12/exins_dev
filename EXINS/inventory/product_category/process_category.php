<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

// check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_category = $_POST['product_category'];

    // Use prepared statements to prevent SQL Injection
    $stmt = $conn->prepare("INSERT INTO product_category (CATEGORY_NAME) VALUES (?)");
    $stmt->bind_param("s", $product_category);

    if ($stmt->execute()) {
        // Redirect back to the form page after successful submission
        echo "Product added successfully! <br><a href='management_Category.php'>Go back</a>";
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>