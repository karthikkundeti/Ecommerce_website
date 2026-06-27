<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

// Check if product ID is provided
if (!isset($_GET['id'])) {
    header("Location: manage_products.php");
    exit();
}

$id = $_GET['id'];

// Fetch product details
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found!");
}

// Update product
if (isset($_POST['update_product'])) {

    $name = trim($_POST['name']);
    $price = $_POST['price'];
    $description = trim($_POST['description']);

    // Keep old image by default
    $image = $product['image'];

    // Check if a new image is uploaded
    if (!empty($_FILES['image']['name'])) {

        $image = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];

        move_uploaded_file($tmp_name, "../images/" . $image);
    }

    // Update database
    $stmt = $conn->prepare("
        UPDATE products
        SET
            name = ?,
            price = ?,
            description = ?,
            image = ?
        WHERE id = ?
    ");

    $stmt->execute([
        $name,
        $price,
        $description,
        $image,
        $id
    ]);

    header("Location: manage_products.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Product</title>

<style>

body{
    margin:0;
    padding:0;
    font-family:Arial,sans-serif;
    background:#f4f7fa;
}

.container{
    width:50%;
    margin:40px auto;
    background:#fff;
    padding:30px;
    border-radius:8px;
    box-shadow:0 4px 8px rgba(0,0,0,.1);
}

h2{
    text-align:center;
    color:#333;
    margin-bottom:20px;
}

label{
    display:block;
    font-weight:bold;
    margin-bottom:8px;
}

input[type=text],
input[type=number],
textarea{

    width:100%;
    padding:10px;
    margin-bottom:20px;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing:border-box;

}

input[type=file]{
    margin-bottom:20px;
}

textarea{
    resize:vertical;
}

.current-image{
    margin-bottom:20px;
}

.current-image img{
    width:150px;
    border:1px solid #ddd;
    border-radius:5px;
}

button{

    width:100%;
    background:#007bff;
    color:white;
    padding:12px;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-size:16px;

}

button:hover{
    background:#0056b3;
}

.back{

    display:block;
    text-align:center;
    margin-top:20px;
    text-decoration:none;
    color:#28a745;
    font-weight:bold;

}

</style>

</head>

<body>

<div class="container">

<h2>Edit Product</h2>

<form method="POST" enctype="multipart/form-data">

<label>Product Name</label>

<input
type="text"
name="name"
value="<?= htmlspecialchars($product['name']); ?>"
required>

<label>Price</label>

<input
type="number"
step="0.01"
name="price"
value="<?= $product['price']; ?>"
required>

<label>Description</label>

<textarea
name="description"
rows="5"
required><?= htmlspecialchars($product['description']); ?></textarea>

<div class="current-image">

<label>Current Image</label>

<br>

<img
src="../images/<?= htmlspecialchars($product['image']); ?>"
alt="Product Image">

</div>

<label>Change Image (Optional)</label>

<input
type="file"
name="image"
accept="image/*">

<button
type="submit"
name="update_product">

Update Product

</button>

</form>

<a href="manage_products.php" class="back">
← Back to Manage Products
</a>

</div>

</body>
</html>