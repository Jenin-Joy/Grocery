<?php
include("../Assets/Connection/Connection.php");
include('Head.php');

// Fetch data for reports

// 1. Total Sales by Month
$salesByMonthLabels = [];
$salesByMonthData = [];
$sql = "SELECT DATE_FORMAT(booking_date, '%Y-%m') as month, SUM(booking_amount) as total_amount 
        FROM tbl_booking 
        GROUP BY month
        ORDER BY month ASC";
$result = $con->query($sql);
while($row = $result->fetch_assoc()) {
    $salesByMonthLabels[] = $row['month'];
    $salesByMonthData[] = $row['total_amount'];
}


// 2. Sales by Product
$productLabels = [];
$productData = [];
$sql = "SELECT p.product_name, SUM(c.cart_quantity) as total_qty
        FROM tbl_cart c
        INNER JOIN tbl_product p ON c.product_id = p.product_id
        GROUP BY c.product_id";
$result = $con->query($sql);
while($row = $result->fetch_assoc()) {
    $productLabels[] = $row['product_name'];
    $productData[] = $row['total_qty'];
}

// 3. Sales by Category
$categoryLabels = [];
$categoryData = [];
$sql = "SELECT cat.category_name, SUM(c.cart_quantity * CAST(p.product_price AS DECIMAL(10,2))) as total_sales
        FROM tbl_cart c
        INNER JOIN tbl_product p ON c.product_id = p.product_id
        INNER JOIN tbl_subcategory sub ON p.subcategory_id = sub.subcategory_id
        INNER JOIN tbl_category cat ON sub.category_id = cat.category_id
        GROUP BY cat.category_id";
$result = $con->query($sql);
while($row = $result->fetch_assoc()) {
    $categoryLabels[] = $row['category_name'];
    $categoryData[] = $row['total_sales'];
}

// 4. Top Customers by Sales Amount
$customerLabels = [];
$customerData = [];
$sql = "SELECT u.user_name, SUM(b.booking_amount) as total_spent
        FROM tbl_booking b
        INNER JOIN tbl_user u ON b.user_id = u.user_id
        GROUP BY b.user_id
        ORDER BY total_spent DESC
        LIMIT 5";
$result = $con->query($sql);
while($row = $result->fetch_assoc()) {
    $customerLabels[] = $row['user_name'];
    $customerData[] = $row['total_spent'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Sales Reports</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body { font-family: Arial, sans-serif; background: #f4f7f9; padding: 20px; }

.report-row {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    justify-content: center;
    margin-bottom: 40px;
}

.chart-container {
    flex: 1 1 45%;
    background: #fff;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.1);
    min-width: 350px;
}

h2 { text-align: center; color: #2c3e50; margin-bottom: 20px; font-size: 20px; }
</style>
</head>
<body>

<div class="report-row">
    <div class="chart-container">
        <h2>Total Sales by Date</h2>
        <canvas id="salesByDate"></canvas>
    </div>

    <div class="chart-container">
        <h2>Sales by Product</h2>
        <canvas id="salesByProduct"></canvas>
    </div>
</div>

<div class="report-row">
    <div class="chart-container">
        <h2>Sales by Category</h2>
        <canvas id="salesByCategory"></canvas>
    </div>

    <div class="chart-container">
        <h2>Top Customers by Sales Amount</h2>
        <canvas id="topCustomers"></canvas>
    </div>
</div>

<script>
// Convert PHP arrays to JS
const salesByMonthLabels = <?php echo json_encode($salesByMonthLabels); ?>;
const salesByMonthData = <?php echo json_encode($salesByMonthData); ?>;

const productLabels = <?php echo json_encode($productLabels); ?>;
const productData = <?php echo json_encode($productData); ?>;

const categoryLabels = <?php echo json_encode($categoryLabels); ?>;
const categoryData = <?php echo json_encode($categoryData); ?>;

const customerLabels = <?php echo json_encode($customerLabels); ?>;
const customerData = <?php echo json_encode($customerData); ?>;

// Charts
new Chart(document.getElementById('salesByDate'), {
    type: 'line',
    data: {
        labels: salesByMonthLabels,
        datasets: [{
            label: 'Total Sales',
            data: salesByMonthData,
            borderColor: 'rgba(75, 192, 192, 1)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.4
        }]
    },
    options: {
        scales: {
            x: { title: { display: true, text: 'Month' } },
            y: { title: { display: true, text: 'Total Sales' }, beginAtZero: true }
        }
    }
});

new Chart(document.getElementById('salesByProduct'), {
    type: 'bar',
    data: {
        labels: productLabels,
        datasets: [{
            label: 'Quantity Sold',
            data: productData,
            backgroundColor: '#3498db'
        }]
    },
    options: { scales: { y: { beginAtZero: true } } }
});

new Chart(document.getElementById('salesByCategory'), {
    type: 'pie',
    data: {
        labels: categoryLabels,
        datasets: [{
            label: 'Sales Amount',
            data: categoryData,
            backgroundColor: ['#FF6384','#36A2EB','#FFCE56','#4BC0C0','#9b59b6']
        }]
    }
});

new Chart(document.getElementById('topCustomers'), {
    type: 'bar',
    data: {
        labels: customerLabels,
        datasets: [{
            label: 'Total Spent',
            data: customerData,
            backgroundColor: '#e67e22'
        }]
    },
    options: { indexAxis: 'y', scales: { x: { beginAtZero: true } } }
});
</script>

</body>
</html>

<?php include('Footer.php'); ?>
