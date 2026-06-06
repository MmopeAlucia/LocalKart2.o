<?php

include 'auth.php';
include '../includes/db.php';

$result=
$conn->query(

"SELECT *

FROM products

WHERE status='pending'"
);

?>

<!DOCTYPE html>

<html>

<head>

<title>
Manage Listings
</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>
Pending Listings
</h2>

<table class="table">

<tr>

<th>ID</th>

<th>Title</th>

<th>Price</th>

<th>Action</th>

</tr>

<?php

while(
$row=
$result->fetch_assoc()
)
{
?>

<tr>

<td>
<?php echo $row['product_id']; ?>
</td>

<td>
<?php echo $row['title']; ?>
</td>

<td>
R<?php echo $row['price']; ?>
</td>

<td>

<a
href="approve.php?id=<?php echo $row['product_id']; ?>"
class="btn btn-success">

Approve

</a>

<a
href="reject.php?id=<?php echo $row['product_id']; ?>"
class="btn btn-danger">

Reject

</a>

</td>

</tr>

<?php
}
?>

</table>

</div>

</body>

</html>