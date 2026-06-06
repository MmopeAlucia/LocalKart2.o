<?php

include 'auth.php';
include '../includes/db.php';

$users =
$conn->query(
"SELECT * FROM users"
)->num_rows;

$products =
$conn->query(
"SELECT * FROM products"
)->num_rows;

$pending =
$conn->query(
"SELECT * FROM products
WHERE status='pending'"
)->num_rows;

$orders =
$conn->query(
"SELECT * FROM orders"
)->num_rows;

?>

<!DOCTYPE html>

<html>

<head>

<title>
Admin Dashboard
</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h1>
LocalKart 2.0 Admin Dashboard
</h1>

<div class="row">

<div class="col-md-3">

<div class="card p-3">

<h3>
Users
</h3>

<h2>
<?php echo $users; ?>
</h2>

</div>

</div>

<div class="col-md-3">

<div class="card p-3">

<h3>
Products
</h3>

<h2>
<?php echo $products; ?>
</h2>

</div>

</div>

<div class="col-md-3">

<div class="card p-3">

<h3>
Pending
</h3>

<h2>
<?php echo $pending; ?>
</h2>

</div>

</div>

<div class="col-md-3">

<div class="card p-3">

<h3>
Orders
</h3>

<h2>
<?php echo $orders; ?>
</h2>

</div>

</div>

</div>

<hr>

<a
href="products.php"
class="btn btn-primary">

Manage Listings

</a>

<a
href="users.php"
class="btn btn-warning">

Manage Users

</a>

<a
href="reports.php"
class="btn btn-success">

Reports

</a>

</div>

</body>

</html>