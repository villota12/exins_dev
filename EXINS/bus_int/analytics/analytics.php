<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

// Default date range (current month)
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

// Sanitize dates for SQL query
$s_date = mysqli_real_escape_string($conn, $start_date);
$e_date = mysqli_real_escape_string($conn, $end_date);

// Filter selections
$selected_metric = isset($_GET['metric']) ? $_GET['metric'] : 'amount'; // 'amount' or 'quantity'
$selected_category = isset($_GET['category_filter']) ? $_GET['category_filter'] : 'all'; // 'all' or category ID

// 1. Remaining quantity for each category
$query_inv = "
    SELECT 
        c.CATEGORY_NAME, 
        SUM(p.quantity) AS remaining_quantity
    FROM 
        products p
    JOIN 
        product_category c ON p.category_id = c.ID
    GROUP BY 
        c.CATEGORY_NAME
    ORDER BY 
        remaining_quantity DESC
";
$result_inv = mysqli_query($conn, $query_inv);
$inv_categories = [];
$inv_quantities = [];
if ($result_inv) {
    while ($row = mysqli_fetch_assoc($result_inv)) {
        $inv_categories[] = $row['CATEGORY_NAME'];
        $inv_quantities[] = (int) $row['remaining_quantity'];
    }
}

// 2. Total Sales for each category (Filtered by Date Range)
$query_sales = "
    SELECT 
        c.CATEGORY_NAME, 
        SUM(t.amount) AS total_sales
    FROM 
        transactions t
    JOIN 
        products p ON t.product_id = p.product_id
    JOIN 
        product_category c ON p.category_id = c.ID
    WHERE 
        t.transaction_date BETWEEN '$s_date' AND '$e_date'
    GROUP BY 
        c.CATEGORY_NAME
    ORDER BY 
        total_sales DESC
";
$result_sales = mysqli_query($conn, $query_sales);
$sales_categories = [];
$sales_amounts = [];
if ($result_sales) {
    while ($row = mysqli_fetch_assoc($result_sales)) {
        $sales_categories[] = $row['CATEGORY_NAME'];
        $sales_amounts[] = (float) $row['total_sales'];
    }
}

// 3. Total Amount of Expenses for each category (Filtered by Date Range)
$query_exp = "
    SELECT 
        ec.CATEGORY_NAME, 
        SUM(e.amount) AS total_expenses
    FROM 
        expenses e
    JOIN 
        expense_category ec ON e.category_id = ec.ID
    WHERE 
        e.expense_date BETWEEN '$s_date' AND '$e_date'
    GROUP BY 
        ec.CATEGORY_NAME
    ORDER BY 
        total_expenses DESC
";
$result_exp = mysqli_query($conn, $query_exp);
$exp_categories = [];
$exp_amounts = [];
if ($result_exp) {
    while ($row = mysqli_fetch_assoc($result_exp)) {
        $exp_categories[] = $row['CATEGORY_NAME'];
        $exp_amounts[] = (float) $row['total_expenses'];
    }
}

// Fetch categories for dropdown filter
$category_list_query = "SELECT ID, CATEGORY_NAME FROM product_category ORDER BY CATEGORY_NAME ASC";
$category_list_result = mysqli_query($conn, $category_list_query);

// 4. Transaction Types Analytics (Returned, Lost, Damaged, Sold) - Metric: Amount or Quantity
$metric_column = ($selected_metric === 'quantity') ? 't.quantity' : 't.amount';
$metric_label = ($selected_metric === 'quantity') ? 'Total Quantity' : 'Total Amount';

$category_where_clause = "";
if ($selected_category !== 'all') {
    $cat_id_esc = mysqli_real_escape_string($conn, $selected_category);
    $category_where_clause = " AND p.category_id = '$cat_id_esc'";
}

$query_types = "
    SELECT 
        t.transaction_type, 
        SUM($metric_column) AS metric_total
    FROM 
        transactions t
    JOIN 
        products p ON t.product_id = p.product_id
    WHERE 
        t.transaction_date BETWEEN '$s_date' AND '$e_date'
        $category_where_clause
    GROUP BY 
        t.transaction_type
";
$result_types = mysqli_query($conn, $query_types);
$types_data = [
    'Sold' => 0,
    'Returned' => 0,
    'Damaged' => 0,
    'Lost' => 0
];
if ($result_types) {
    while ($row = mysqli_fetch_assoc($result_types)) {
        $type = ucfirst(strtolower($row['transaction_type']));
        if (array_key_exists($type, $types_data)) {
            $types_data[$type] = ($selected_metric === 'quantity') ? (int) $row['metric_total'] : (float) $row['metric_total'];
        }
    }
}

// 6. Highest to Lowest Spender (Customer Name, Total Quantity & Total Amount) with Category Filter
$query_spenders = "
    SELECT 
        t.customer_name, 
        SUM(t.quantity) AS total_qty, 
        SUM(t.amount) AS total_amt
    FROM 
        transactions t
    JOIN 
        products p ON t.product_id = p.product_id
    WHERE 
        t.transaction_date BETWEEN '$s_date' AND '$e_date'
        AND t.customer_name IS NOT NULL 
        AND t.customer_name != ''
        $category_where_clause
    GROUP BY 
        t.customer_name
    ORDER BY 
        total_amt DESC
    LIMIT 10
";
$result_spenders = mysqli_query($conn, $query_spenders);
$spender_names = [];
$spender_amounts = [];
$spender_quantities = [];
if ($result_spenders) {
    while ($row = mysqli_fetch_assoc($result_spenders)) {
        $spender_names[] = $row['customer_name'];
        $spender_amounts[] = (float) $row['total_amt'];
        $spender_quantities[] = (int) $row['total_qty'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprehensive Business Analytics Dashboard</title>
    <!-- Include Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="../../styles/analytics.css">
</head>

<body>

    <div class="container">
        <h2>Business & Inventory Analytics Dashboard</h2>

        <!-- Comprehensive Filter Form -->
        <div class="card">
            <form method="GET" class="filter-form">
                <label for="start_date">Start Date:</label>
                <input type="date" id="start_date" name="start_date"
                    value="<?php echo htmlspecialchars($start_date); ?>">

                <label for="end_date">End Date:</label>
                <input type="date" id="end_date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>">

                <label for="metric">Metric (Types 4):</label>
                <select id="metric" name="metric">
                    <option value="amount" <?php if ($selected_metric == 'amount')
                        echo 'selected'; ?>>Amount</option>
                    <option value="quantity" <?php if ($selected_metric == 'quantity')
                        echo 'selected'; ?>>Quantity
                    </option>
                </select>

                <label for="category_filter">Category Filter:</label>
                <select id="category_filter" name="category_filter">
                    <option value="all">All Categories</option>
                    <?php
                    if ($category_list_result) {
                        while ($cat = mysqli_fetch_assoc($category_list_result)) {
                            $selected = ($selected_category == $cat['ID']) ? 'selected' : '';
                            echo '<option value="' . $cat['ID'] . '" ' . $selected . '>' . htmlspecialchars($cat['CATEGORY_NAME']) . '</option>';
                        }
                    }
                    ?>
                </select>

                <button type="submit">Apply Filters</button>
            </form>
        </div>

        <!-- Chart 1: Remaining Quantity -->
        <div class="card">
            <h3>1. Remaining Quantity for Each Category (Highest to Lowest)</h3>
            <canvas id="inventoryChart"></canvas>
        </div>

        <!-- Chart 2: Total Sales -->
        <div class="card">
            <h3>2. Total Sales for Each Category (Highest to Lowest)</h3>
            <canvas id="salesChart"></canvas>
        </div>

        <!-- Chart 3: Total Expenses -->
        <div class="card">
            <h3>3. Total Amount of Expenses for Each Category (Highest to Lowest)</h3>
            <canvas id="expenseChart"></canvas>
        </div>

        <!-- Chart 4: Transaction Types (Returned, Lost, Damaged, Sold) -->
        <div class="card">
            <h3>4. Transaction Types Analytics (<?php echo ucfirst($selected_metric); ?>)</h3>
            <canvas id="typesChart"></canvas>
        </div>

        <!-- Chart 6: Highest to Lowest Spender -->
        <div class="card">
            <h3>6. Highest to Lowest Spenders (Top Customers)</h3>
            <canvas id="spendersChart"></canvas>
        </div>
    </div>

    <script>
        // 1. Inventory Chart
        const invCtx = document.getElementById('inventoryChart').getContext('2d');
        new Chart(invCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($inv_categories); ?>,
                datasets: [{
                    label: 'Remaining Quantity',
                    data: <?php echo json_encode($inv_quantities); ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true } }
            }
        });

        // 2. Sales Chart
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        new Chart(salesCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($sales_categories); ?>,
                datasets: [{
                    label: 'Total Sales',
                    data: <?php echo json_encode($sales_amounts); ?>,
                    backgroundColor: 'rgba(40, 167, 69, 0.7)',
                    borderColor: 'rgba(40, 167, 69, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true } }
            }
        });

        // 3. Expense Chart
        const expCtx = document.getElementById('expenseChart').getContext('2d');
        new Chart(expCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($exp_categories); ?>,
                datasets: [{
                    label: 'Total Expenses',
                    data: <?php echo json_encode($exp_amounts); ?>,
                    backgroundColor: 'rgba(220, 53, 69, 0.7)',
                    borderColor: 'rgba(220, 53, 69, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true } }
            }
        });

        // 4. Types Chart (Sold, Returned, Damaged, Lost)
        const typesCtx = document.getElementById('typesChart').getContext('2d');
        new Chart(typesCtx, {
            type: 'bar',
            data: {
                labels: ['Sold', 'Returned', 'Damaged', 'Lost'],
                datasets: [{
                    label: '<?php echo $metric_label; ?>',
                    data: [
                        <?php echo $types_data['Sold']; ?>,
                        <?php echo $types_data['Returned']; ?>,
                        <?php echo $types_data['Damaged']; ?>,
                        <?php echo $types_data['Lost']; ?>
                    ],
                    backgroundColor: [
                        'rgba(40, 167, 69, 0.7)',
                        'rgba(255, 193, 7, 0.7)',
                        'rgba(23, 162, 184, 0.7)',
                        'rgba(108, 117, 125, 0.7)'
                    ],
                    borderColor: [
                        'rgba(40, 167, 69, 1)',
                        'rgba(255, 193, 7, 1)',
                        'rgba(23, 162, 184, 1)',
                        'rgba(108, 117, 125, 1)'
                    ],
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });

        // 6. Spenders Chart (Highest to Lowest Spender with Amount & Quantity indicators)
        const spendersCtx = document.getElementById('spendersChart').getContext('2d');
        new Chart(spendersCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($spender_names); ?>,
                datasets: [
                    {
                        label: 'Total Amount',
                        data: <?php echo json_encode($spender_amounts); ?>,
                        backgroundColor: 'rgba(23, 162, 184, 0.7)',
                        borderColor: 'rgba(23, 162, 184, 1)',
                        borderWidth: 1,
                        borderRadius: 4
                    },
                    {
                        label: 'Total Quantity',
                        data: <?php echo json_encode($spender_quantities); ?>,
                        backgroundColor: 'rgba(255, 159, 64, 0.7)',
                        borderColor: 'rgba(255, 159, 64, 1)',
                        borderWidth: 1,
                        borderRadius: 4
                    }
                ]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                scales: { x: { beginAtZero: true } }
            }
        });
    </script>

</body>

</html>