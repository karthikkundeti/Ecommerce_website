<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

// Total Products
$productStmt = $conn->query("SELECT COUNT(*) FROM products");
$totalProducts = $productStmt->fetchColumn();

// Total Users (excluding admins)
$userStmt = $conn->query("SELECT COUNT(*) FROM users WHERE role='user'");
$totalUsers = $userStmt->fetchColumn();

// Total Orders
$orderStmt = $conn->query("SELECT COUNT(*) FROM orders");
$totalOrders = $orderStmt->fetchColumn();

// Total Revenue
$revenueStmt = $conn->query("SELECT SUM(total_amount) FROM orders");
$totalRevenue = $revenueStmt->fetchColumn();

if ($totalRevenue == null) {
    $totalRevenue = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#f5f5f5;
}

.header{
    background:#343a40;
    color:white;
    padding:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.header a{
    color:white;
    text-decoration:none;
    background:#dc3545;
    padding:10px 15px;
    border-radius:5px;
}

.container{
    width:90%;
    margin:30px auto;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}

.card{
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.1);
    text-align:center;
}

.card h2{
    color:#007bff;
    margin-bottom:15px;
}

.card p{
    font-size:28px;
    font-weight:bold;
}

.menu{
    margin-top:40px;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:20px;
}

.menu a{
    text-decoration:none;
    background:#28a745;
    color:white;
    padding:20px;
    text-align:center;
    border-radius:10px;
    font-size:18px;
}

.menu a:hover{
    background:#218838;
}

</style>

</head>

<body>

<div class="header">

<h1>Admin Dashboard</h1>

<a href="logout.php">Logout</a>

</div>

<div class="container">

<div class="cards">

<div class="card">
<h2>Total Products</h2>
<p><?php echo $totalProducts; ?></p>
</div>

<div class="card">
<h2>Total Users</h2>
<p><?php echo $totalUsers; ?></p>
</div>

<div class="card">
<h2>Total Orders</h2>
<p><?php echo $totalOrders; ?></p>
</div>

<div class="card">
<h2>Total Revenue</h2>
<p>$<?php echo number_format($totalRevenue,2); ?></p>
</div>

</div>

<div class="menu">

<a href="manage_products.php">Manage Products</a>

<a href="manage_orders.php">Manage Orders</a>

<a href="manage_users.php">Manage Users</a>

<a href="../index.php">View Website</a>

</div>

</div>

</body>
</html>