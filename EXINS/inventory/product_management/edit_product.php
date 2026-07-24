<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

if (!isset($_GET['id'])) {
    header("Location: management_product.php");
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$product) {
    echo "Product not found.";
    exit();
}

$category_result = $conn->query("SELECT ID, CATEGORY_NAME FROM product_category");
$bale_result = $conn->query("SELECT id, bale_name FROM bales");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link rel="stylesheet" href="../../form.css">
</head>

<body>

    <form action="update_product.php" enctype="multipart/form-data" method="POST">
        <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
        <input type="hidden" name="old_image" value="<?php echo $product['image_path']; ?>">

        <h2>Edit Product Form</h2>

        <label for="product_name">Product Name:</label><br>
        <input type="text" id="product_name" name="product_name"
            value="<?php echo htmlspecialchars($product['product_name']); ?>" required><br>

        <label for="category_id">Category:</label><br>
        <select name="category_id" id="category_id" required>
            <?php
            while ($cat = $category_result->fetch_assoc()) {
                $selected = ($cat['ID'] == $product['category_id']) ? "selected" : "";
                echo "<option value='{$cat['ID']}' {$selected}>{$cat['CATEGORY_NAME']}</option>";
            }
            ?>
        </select><br>

        <label for="bale_id">Bale:</label><br>
        <select name="bale_id" id="bale_id" required>
            <?php
            while ($bale = $bale_result->fetch_assoc()) {
                $selected = ($bale['id'] == $product['bale_id']) ? "selected" : "";
                echo "<option value='{$bale['id']}' {$selected}>{$bale['bale_name']}</option>";
            }
            ?>
        </select><br>

        <label for="quantity">Quantity:</label><br>
        <input type="number" id="quantity" name="quantity" value="<?php echo $product['quantity']; ?>" min="0"
            required><br>

        <label for="product_image">New Image (Optional):</label><br>
        <input type="file" id="product_image" name="product_image" accept="image/*"><br>
        <?php if (!empty($product['image_path'])): ?>
            <p>Current Image:</p>
            <img src="<?php echo $product['image_path']; ?>" width="80" height="80" style="object-fit:cover;"><br>
        <?php endif; ?>

        <label for="description">Description:</label><br>
        <textarea id="description" name="description"
            rows="3"><?php echo htmlspecialchars($product['description']); ?></textarea><br>

        <div id="submitorcancel">
            <input type="submit" value="UPDATE" id="submit">
            <a href="management_product.php">Cancel</a>
        </div>
    </form>

</body>

</html>
<?php $conn->close(); ?>