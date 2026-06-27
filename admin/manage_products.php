<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

// Fetch all products
$stmt = $conn->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Products</title>

<style>

body{
    font-family:Arial,sans-serif;
    background:#f4f7fa;
    margin:0;
}

.container{
    width:90%;
    margin:40px auto;
    background:#fff;
    padding:30px;
    border-radius:8px;
    box-shadow:0 4px 8px rgba(0,0,0,.1);
}

h2{
    text-align:center;
    color:#333;
}

.top-buttons{
    display:flex;
    justify-content:space-between;
    margin:20px 0;
}

.btn{
    padding:10px 20px;
    text-decoration:none;
    border-radius:5px;
    color:white;
}

.add{
    background:#28a745;
}

.back{
    background:#6c757d;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th,
table td{
    border:1px solid #ddd;
    padding:12px;
    text-align:center;
}

table th{
    background:#28a745;
    color:white;
}

table img{
    width:70px;
    height:70px;
    object-fit:cover;
    border-radius:5px;
}

.actions a{
    padding:6px 10px;
    margin:3px;
    text-decoration:none;
    border-radius:4px;
}

.edit{
    background:#007bff;
    color:white;
}

.delete{
    background:#dc3545;
    color:white;
}

.actions a:hover{
    opacity:.9;
}

</style>

</head>

<body>

<div class="container">

<h2>Manage Products</h2>

<div class="top-buttons">

<a href="add_product.php" class="btn add">
+ Add Product
</a>

<a href="dashboard.php" class="btn back">
Back to Dashboard
</a>

</div>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Price</th>
<th>Description</th>
<th>Image</th>
<th>Actions</th>
</tr>

<?php foreach($products as $product): ?>

<tr>

<td><?= $product['id']; ?></td>

<td><?= htmlspecialchars($product['name']); ?></td>

<td>$<?= number_format($product['price'],2); ?></td>

<td><?= htmlspecialchars($product['description']); ?></td>

<td>
<img src="../images/<?= htmlspecialchars($product['image']); ?>" alt="Product Image">
</td>

<td class="actions">

<a class="edit"
href="edit_product.php?id=<?= $product['id']; ?>">
Edit
</a>

<a class="delete"
href="delete_product.php?id=<?= $product['id']; ?>"
onclick="return confirm('Are you sure you want to delete this product?');">
Delete
</a>

</td>

</tr>

<?php endforeach; ?>

</table>

</div>

</body>
</html>