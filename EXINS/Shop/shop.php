<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';
$categories = $conn->query("SELECT * FROM product_category");

// Fetch only products where quantity is greater than 0
$products = $conn->query("SELECT * FROM products WHERE quantity > 0");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Shop</title>
    <link rel="stylesheet" href="../styles/shop.css">
</head>

<body>

    <h2>Shop</h2>

    <!-- Filter Buttons -->
    <button class="cat-btn" onclick="filterSelection('all')">Show All</button>
    <?php while ($cat = $categories->fetch_assoc()): ?>
        <button class="cat-btn"
            onclick="filterSelection('<?php echo $cat['ID']; ?>')"><?php echo $cat['CATEGORY_NAME']; ?></button>
    <?php endwhile; ?>

    <!-- Products Grid -->
    <div id="product-container">
        <?php while ($p = $products->fetch_assoc()): ?>
            <div class="product-card" data-category="<?php echo $p['category_id']; ?>">
                <?php if (!empty($p['image_path'])): ?>
                    <img src="<?php echo $p['image_path']; ?>" alt="Product Image">
                <?php endif; ?>

                <strong><?php echo htmlspecialchars($p['product_name']); ?></strong>
                <span class="stock-label">Available: <?php echo $p['quantity']; ?></span>

                <form action="checkout.php" method="POST">
                    <input type="hidden" name="pid" value="<?php echo $p['product_id']; ?>">
                    <input type="hidden" name="pname" value="<?php echo htmlspecialchars($p['product_name']); ?>">
                    <!-- Safely check if 'price' column exists in database row array -->
                    <input type="hidden" name="price" value="<?php echo isset($p['price']) ? $p['price'] : '0.00'; ?>">
                    <input type="submit" value="Checkout">
                </form>
            </div>
        <?php endwhile; ?>
    </div>

    <script>
        function filterSelection(c) {
            let x = document.getElementsByClassName("product-card");
            for (let i = 0; i < x.length; i++) {
                if (c == "all" || x[i].getAttribute("data-category") == c) {
                    x[i].style.display = "inline-block";
                } else {
                    x[i].style.display = "none";
                }
            }
        }
    </script>

</body>

</html>