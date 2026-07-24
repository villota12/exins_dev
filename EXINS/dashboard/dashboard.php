<?php
include $_SERVER['DOCUMENT_ROOT'] . '/EXINS/db_connection.php';

// --- GET FILTER DATES ---
$start_date = $_GET['start_date'] ?? '';
$end_date = $_GET['end_date'] ?? '';

// Build optional date clauses for SQL
$transaction_date_filter = "";
$expense_date_filter = "";

if (!empty($start_date) && !empty($end_date)) {
    $s_safe = mysqli_real_escape_string($conn, $start_date);
    $e_safe = mysqli_real_escape_string($conn, $end_date);

    $transaction_date_filter = " AND transaction_date BETWEEN '$s_safe 00:00:00' AND '$e_safe 23:59:59'";
    $expense_date_filter = " AND expense_date BETWEEN '$s_safe 00:00:00' AND '$e_safe 23:59:59'";
}


// --- 1. FETCH HOMEPAGE METRICS (KPIs) ---

// Total Customers (Filtered by date if selected)
$query_customers = "SELECT COUNT(DISTINCT customer_name) AS total_customers FROM transactions WHERE 1=1" . $transaction_date_filter;
$result_customers = mysqli_query($conn, $query_customers);
$total_customers = mysqli_fetch_assoc($result_customers)['total_customers'] ?? 0;

// Total Sales (Sum of amount where transaction_type = 'Sold')
$query_sales = "SELECT SUM(amount) AS total_sales FROM transactions WHERE transaction_type = 'Sold'" . $transaction_date_filter;
$result_sales = mysqli_query($conn, $query_sales);
$total_sales = mysqli_fetch_assoc($result_sales)['total_sales'] ?? 0;

// Total Expenses
$query_expenses = "SELECT SUM(amount) AS total_expenses FROM expenses WHERE 1=1" . $expense_date_filter;
$result_expenses = mysqli_query($conn, $query_expenses);
$total_expenses = mysqli_fetch_assoc($result_expenses)['total_expenses'] ?? 0;

// Total Gross Profit (Sold items amount minus cost: quantity * price_per_piece)
$query_profit = "
    SELECT SUM(t.amount - (t.quantity * b.price_per_piece)) AS total_profit 
    FROM transactions t
    JOIN products p ON t.product_id = p.product_id
    JOIN bales b ON p.bale_id = b.id
    WHERE t.transaction_type = 'Sold'" . $transaction_date_filter;
$result_profit = mysqli_query($conn, $query_profit);
$gross_profit = mysqli_fetch_assoc($result_profit)['total_profit'] ?? 0;

// Net Profit (Gross Profit - Total Expenses)
$net_profit = $gross_profit - $total_expenses;

// Total Remaining Asset Amount
$query_assets = "
    SELECT SUM(p.quantity * b.price_per_piece) AS total_assets 
    FROM products p
    JOIN bales b ON p.bale_id = b.id
";
$result_assets = mysqli_query($conn, $query_assets);
$total_assets = mysqli_fetch_assoc($result_assets)['total_assets'] ?? 0;


// --- 2. FETCH DATA FOR CHART (Sales & Expenses per Period for 'Sold' transactions) ---
$months = [];
$sales_data = [];
$expense_data = [];

// Monthly Sales for 'Sold' transactions
$query_chart_sales = "SELECT DATE_FORMAT(transaction_date, '%Y-%m') AS period, SUM(amount) AS total FROM transactions WHERE transaction_type = 'Sold'" . $transaction_date_filter . " GROUP BY period ORDER BY period ASC";
$res_cs = mysqli_query($conn, $query_chart_sales);
$sales_by_month = [];
while ($row = mysqli_fetch_assoc($res_cs)) {
    $sales_by_month[$row['period']] = $row['total'];
}

// Monthly Expenses
$query_chart_exp = "SELECT DATE_FORMAT(expense_date, '%Y-%m') AS period, SUM(amount) AS total FROM expenses WHERE 1=1" . $expense_date_filter . " GROUP BY period ORDER BY period ASC";
$res_ce = mysqli_query($conn, $query_chart_exp);
$expenses_by_month = [];
while ($row = mysqli_fetch_assoc($res_ce)) {
    $expenses_by_month[$row['period']] = $row['total'];
}

// Combine all unique periods
$all_periods = array_unique(array_merge(array_keys($sales_by_month), array_keys($expenses_by_month)));
sort($all_periods);

foreach ($all_periods as $period) {
    $s = $sales_by_month[$period] ?? 0;
    $e = $expenses_by_month[$period] ?? 0;

    $months[] = $period;
    $sales_data[] = $s;
    $expense_data[] = $e;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - Homepage</title>
    <!-- Include Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Include Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gray-100 font-sans leading-normal tracking-normal">

    <div class="container mx-auto p-6">

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <h1 class="text-3xl font-bold text-gray-800">Dashboard Overview</h1>

            <!-- Date Range Filter Form -->
            <form method="GET" action="" class="flex flex-wrap items-center gap-3 bg-white p-3 rounded-lg shadow-md">
                <div>
                    <label class="block text-xs font-semibold text-gray-600">Start Date</label>
                    <input type="date" name="start_date" value="<?php echo htmlspecialchars($start_date); ?>"
                        class="border rounded px-2 py-1 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600">End Date</label>
                    <input type="date" name="end_date" value="<?php echo htmlspecialchars($end_date); ?>"
                        class="border rounded px-2 py-1 text-sm">
                </div>
                <div class="flex items-end gap-2 mt-4 md:mt-0">
                    <button type="submit"
                        class="bg-blue-600 text-white px-4 py-1.5 rounded text-sm font-semibold hover:bg-blue-700">Filter</button>
                    <a href="dashboard.php"
                        class="bg-gray-300 text-gray-700 px-3 py-1.5 rounded text-sm font-semibold hover:bg-gray-400">Reset</a>

                </div>
            </form>
        </div>

        <!-- KPI Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6 mb-8">

            <!-- Total Customers -->
            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-blue-500">
                <p class="text-gray-500 uppercase text-sm font-semibold">Total Customers</p>
                <p class="text-3xl font-bold text-gray-800 mt-2"><?php echo number_format($total_customers); ?></p>
            </div>

            <!-- Total Sales -->
            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-green-500">
                <p class="text-gray-500 uppercase text-sm font-semibold">Total Sales (Sold)</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">$<?php echo number_format($total_sales, 2); ?></p>
            </div>

            <!-- Gross Profit -->
            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-indigo-500">
                <p class="text-gray-500 uppercase text-sm font-semibold">Gross Profit</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">$<?php echo number_format($gross_profit, 2); ?></p>
            </div>

            <!-- Net Profit -->
            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-purple-500">
                <p class="text-gray-500 uppercase text-sm font-semibold">Net Profit</p>
                <p class="text-3xl font-bold text-<?php echo ($net_profit >= 0) ? 'gray-800' : 'red-600'; ?> mt-2">
                    $<?php echo number_format($net_profit, 2); ?></p>
            </div>

            <!-- Total Remaining Asset Amount -->
            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-yellow-500">
                <p class="text-gray-500 uppercase text-sm font-semibold">Remaining Assets</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">$<?php echo number_format($total_assets, 2); ?></p>
            </div>

            <!-- Total Expenses -->
            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-red-500">
                <p class="text-gray-500 uppercase text-sm font-semibold">Total Expenses</p>
                <p class="text-3xl font-bold text-gray-800 mt-2">$<?php echo number_format($total_expenses, 2); ?></p>
            </div>

        </div>

        <!-- Chart Section -->
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Sales & Expenses Overview</h2>
            <div class="relative h-96">
                <canvas id="financialChart"></canvas>
            </div>
        </div>

    </div>

    <!-- Chart Script -->
    <script>
        const ctx = document.getElementById('financialChart').getContext('2d');
        const financialChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($months); ?>,
                datasets: [
                    {
                        label: 'Sales',
                        data: <?php echo json_encode($sales_data); ?>,
                        backgroundColor: 'rgba(34, 197, 94, 0.7)',
                        borderColor: 'rgba(34, 197, 94, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Expenses',
                        data: <?php echo json_encode($expense_data); ?>,
                        backgroundColor: 'rgba(239, 68, 68, 0.7)',
                        borderColor: 'rgba(239, 68, 68, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

</body>

</html>