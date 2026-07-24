<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

// Fetch categories for the form and filter buttons
$category_result = $conn->query("SELECT ID, CATEGORY_NAME FROM product_category");
// Reset pointer or re-query for filter buttons if needed, or just fetch into an array
$categories_for_filter = $conn->query("SELECT ID, CATEGORY_NAME FROM product_category");

// Fetch bales
$bale_result = $conn->query("SELECT id, bale_name FROM bales");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>
    <link rel="stylesheet" href="../../styles/form.css">
    <link rel="stylesheet" href="../../styles/database.css">
    <link rel="stylesheet" href="../../styles/management_product.css">

</head>

<body>

    <form action="process_product.php" enctype="multipart/form-data" method="POST">
        <h2>Product Management Form</h2>

        <!-- PRODUCT NAME -->
        <label for="product_name">Product Name:</label><br>
        <input type="text" id="product_name" name="product_name" required><br>

        <!-- CATEGORY -->
        <label for="category_id">Category:</label><br>
        <select name="category_id" id="category_id" required>
            <option value="">-- Select Category --</option>
            <?php
            if ($category_result && $category_result->num_rows > 0) {
                while ($cat = $category_result->fetch_assoc()) {
                    echo "<option value='{$cat['ID']}'>{$cat['CATEGORY_NAME']}</option>";
                }
            }
            ?>
        </select><br>

        <!-- BALE -->
        <label for="bale_id">Bale:</label><br>
        <select name="bale_id" id="bale_id" required>
            <option value="">-- Select Bale --</option>
            <?php
            if ($bale_result && $bale_result->num_rows > 0) {
                while ($bale = $bale_result->fetch_assoc()) {
                    echo "<option value='{$bale['id']}'>{$bale['bale_name']}</option>";
                }
            }
            ?>
        </select><br>

        <!-- QUANTITY -->
        <label for="quantity">Quantity:</label><br>
        <input type="number" id="quantity" name="quantity" min="0" required><br>

        <!-- IMAGE -->
        <label for="product_image">Product Image:</label><br>
        <input type="file" id="product_image" name="product_image" accept="image/*"><br>

        <!-- DESCRIPTION -->
        <label for="description">Description:</label><br>
        <textarea id="description" name="description" rows="3"></textarea><br>

        <!-- SUBMIT / RESET -->
        <div id="submitorcancel">
            <input type="submit" value="SUBMIT" id="submit">
            <input type="reset" value="CANCEL" id="reset">
        </div>
    </form>

    <hr>

    <h3>Product Database</h3>

    <!-- Filter Buttons -->
    <div class="filter-container">
        <button class="cat-btn active" onclick="filterTable('all', this)">Show All</button>
        <?php while ($cat_f = $categories_for_filter->fetch_assoc()): ?>
            <button class="cat-btn"
                onclick="filterTable('<?php echo $cat_f['ID']; ?>', this)"><?php echo $cat_f['CATEGORY_NAME']; ?></button>
        <?php endwhile; ?>
    </div>

    <table border="1" id="productTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Bale</th>
                <th>Quantity</th>
                <th>Picture</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // MODIFIED SQL: Added WHERE p.quantity > 0 to automatically hide out-of-stock items
            $sql = "SELECT p.product_id, p.product_name, p.category_id, c.CATEGORY_NAME, b.bale_name, p.quantity, p.image_path, p.description 
                    FROM products p
                    LEFT JOIN product_category c ON p.category_id = c.ID
                    LEFT JOIN bales b ON p.bale_id = b.id
                    WHERE p.quantity > 0";

            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $imgSrc = !empty($row['image_path']) ? $row['image_path'] : '';
                    $imgDisplay = !empty($imgSrc) ? "<img src='{$imgSrc}' width='80' height='80' alt='Product Image' style='object-fit:cover;'>" : "No Image";

                    echo "<tr class='product-row' data-category='{$row['category_id']}'>
                        <td>{$row['product_id']}</td>
                        <td>{$row['product_name']}</td>
                        <td>{$row['CATEGORY_NAME']}</td>
                        <td>{$row['bale_name']}</td>
                        <td>{$row['quantity']}</td>
                        <td>{$imgDisplay}</td>
                        <td>{$row['description']}</td>
                        <td>
                            <a href='edit_product.php?id={$row['product_id']}'>Edit</a> | 
                            <a href='delete_product.php?id={$row['product_id']}' onclick='return confirm(\"Are you sure you want to delete this product?\")'>Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='8' style='text-align:center;'>No available products found.</td></tr>";
            }
            $conn->close();
            ?>
        </tbody>
    </table>

    <script>
        function filterTable(categoryId, buttonElement) {
            // Update active state on buttons
            let buttons = document.getElementsByClassName('cat-btn');
            for (let btn of buttons) {
                btn.classList.remove('active');
            }
            buttonElement.classList.add('active');

            // Filter table rows
            let rows = document.getElementsByClassName('product-row');
            for (let row of rows) {
                let rowCat = row.getAttribute('data-category');
                if (categoryId === 'all' || rowCat === categoryId) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        }
    </script>

</body>

</html>