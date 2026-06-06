<?php

include 'auth.php';
include '../includes/db.php';

$buyers=
$conn->query(
"SELECT * FROM users
WHERE role='buyer'"
)->num_rows;

$sellers=
$conn->query(
"SELECT * FROM users
WHERE role='seller'"
)->num_rows;

$approved=
$conn->query(
"SELECT * FROM products
WHERE status='approved'"
)->num_rows;

?>

<!DOCTYPE html>

<html>

<head>

<title>
Reports
</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h1>
Reports
</h1>

<div class="card p-4">

<p>
Total Buyers:
<?php echo $buyers; ?>
</p>

<p>
Total Sellers:
<?php echo $sellers; ?>
</p>

<p>
Approved Products:
<?php echo $approved; ?>
</p>

</div>

</div>

</body>

</html>