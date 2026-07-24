<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';
?>

<!DOCTYPEhtml>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Categories</title>
        <link rel="stylesheet" href="../../styles/form.css">
        <link rel="stylesheet" href="../../styles/database.css">
    </head>

    <body>
        <form action="process_Category.php" method="POST">
            <h1>Product Category</h1>

            <!-- PRODUCT CATEGORY -->
            <label for="product_category">Product Category Name: </label>
            <input type="text" id="product_category" name="product_category" required>

            <!-- SUBMIT OR CANCEL -->
            <div id="submitorcancel">
                <input type="submit" value="SUBMIT" id="submit">
                <input type="reset" value="CANCEL" id="reset">
            </div>
        </form>

        <hr>

        <h3>Product Categories Database</h3>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Action</th>
            </tr>
            <?php
            $result = $conn->query("SELECT ID, CATEGORY_NAME FROM product_category");
            while ($row = $result->fetch_assoc()) {
                // Inside your while loop in management_Category.php
                echo "<tr>
                    <td>{$row['ID']}</td>
                    <td>{$row['CATEGORY_NAME']}</td>
                    <td>
                        <a href='edit_category.php?id={$row['ID']}'>Edit</a> | 
                        <a href='delete_category.php?id={$row['ID']}' onclick='return confirm(\"Are you sure you want to delete this?\")'>Delete</a>
                    </td>
                </tr>";
            }
            $conn->close();
            ?>
        </table>
    </body>

    </html>