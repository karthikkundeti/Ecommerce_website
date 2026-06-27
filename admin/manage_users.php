<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../includes/db.php';

// Fetch all users except admins
$stmt = $conn->query("SELECT * FROM users WHERE role='user'");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Users</title>

<style>
body{
    font-family:Arial,sans-serif;
    background:#f4f4f4;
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

.back{
    display:inline-block;
    margin-top:20px;
    text-decoration:none;
    background:#007bff;
    color:white;
    padding:10px 20px;
    border-radius:5px;
}
</style>

</head>

<body>

<div class="container">

<h2>Manage Users</h2>

<table>

<tr>
<th>ID</th>
<th>Username</th>
<th>Email</th>
<th>Role</th>
<th>Created At</th>
</tr>

<?php foreach($users as $user){ ?>

<tr>

<td><?= $user['id']; ?></td>

<td><?= htmlspecialchars($user['username']); ?></td>

<td><?= htmlspecialchars($user['email']); ?></td>

<td><?= htmlspecialchars($user['role']); ?></td>

<td><?= $user['created_at']; ?></td>

</tr>

<?php } ?>

</table>

<br>

<a href="dashboard.php" class="back">
← Back to Dashboard
</a>

</div>

</body>
</html>