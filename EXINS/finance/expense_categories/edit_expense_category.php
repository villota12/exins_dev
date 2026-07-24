<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

$id = $_GET['id'];

// Fetch the existing data
$stmt = $conn->prepare("SELECT CATEGORY_NAME FROM expense_category WHERE ID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
?>

<form action="update_expense_category.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $id; ?>">
    <label>Edit Expense Category Name:</label>
    <input type="text" name="new_name" value="<?php echo $row['CATEGORY_NAME']; ?>" required>
    <input type="submit" value="UPDATE">
</form>