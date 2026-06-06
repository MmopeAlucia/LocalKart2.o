<?php

include 'includes/auth.php';

include 'includes/db.php';

$user_id =
$_SESSION['user_id'];

$sql =
"SELECT * FROM users
WHERE user_id='$user_id'";

$result =
$conn->query($sql);

$user =
$result->fetch_assoc();

?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container mt-5">

<div class="card p-4">

<h2>My Profile</h2>

<hr>

<h4>
<?php
echo $user['fullname'];
?>
</h4>

<p>
Email:
<?php
echo $user['email'];
?>
</p>

<p>
Phone:
<?php
echo $user['phone'];
?>
</p>

<p>
Township:
<?php
echo $user['township'];
?>
</p>

<p>
Role:
<?php
echo $user['role'];
?>
</p>

<a
href="logout.php"
class="btn btn-danger">

Logout

</a>

</div>

</div>

<hr>

<h3>My Orders</h3>

<?php

$result =
$conn->query(

"SELECT *

FROM orders

INNER JOIN products

ON

orders.product_id =
products.product_id

WHERE buyer_id='$user_id'"
);

while(
$order =
$result->fetch_assoc()
)
{
?>

<p>

<?php
echo $order['title'];
?>

-
R

<?php
echo $order['price'];
?>

</p>

<?php
}
?>

<hr>

<h3>My Listings</h3>

<?php

$result =
$conn->query(

"SELECT *

FROM products

WHERE seller_id='$user_id'"
);

while(
$product =
$result->fetch_assoc()
)
{
?>

<p>

<?php
echo $product['title'];
?>

-

<?php
echo $product['status'];
?>

</p>

<?php
}
?>

<img

src="assets/icons/<?php
echo $user['role'];
?>.png"

width="150"
class="mb-3">

<?php include 'includes/footer.php'; ?>