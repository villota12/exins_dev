<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $category_id = $_POST['expense_category'];
    $expense_date = $_POST['expense_date'];
    $amount = $_POST['amount'];
    $description = $_POST['description'];
    $image_path = $_POST['old_image']; // Keep old image by default

    // Check if a new file was uploaded
    if (isset($_FILES['myfile']) && $_FILES['myfile']['error'] == 0) {
        $target_dir = "../../uploads/";
        $file_name = time() . "_" . basename($_FILES['myfile']['name']);
        $image_path = $target_dir . $file_name;
        move_uploaded_file($_FILES['myfile']['tmp_name'], $image_path);
    }

    $stmt = $conn->prepare("UPDATE expenses SET category_id = ?, expense_date = ?, amount = ?, image_path = ?, description = ? WHERE id = ?");
    $stmt->bind_param("isdssi", $category_id, $expense_date, $amount, $image_path, $description, $id);

    if ($stmt->execute()) {
        header("Location: management_expense.php?status=updated");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }

    $stmt->close();
}
$conn->close();
?>