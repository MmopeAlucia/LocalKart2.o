<?php

include 'includes/db.php';

$id =
$_GET['id'];

$conn->query(
"UPDATE products
SET views=views+1

WHERE product_id='$id'"
);

$sql =
"SELECT *

FROM products

INNER JOIN descriptions

ON

products.description_id
=
descriptions.description_id

WHERE product_id='$id'";

$result =
$conn->query($sql);

$product =
$result->fetch_assoc();

?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container mt-5">

<div class="row">

<div class="col-md-6">

<img
src="uploads/<?php
echo $product['photo'];
?>"

class="img-fluid">

</div>

<div class="col-md-6">

<h2>

<?php
echo $product['title'];
?>

</h2>

<h3>

R
<?php
echo $product['price'];
?>

</h3>

<p>

<?php
echo $product['description_text'];
?>

</p>

<p>

Condition:

<?php
echo $product['condition_type'];
?>

</p>

<p>

Views:

<?php
echo $product['views'];
?>

</p>

<a
href="buy.php?id=<?php
echo $product['product_id'];
?>"

class="btn btn-success">

Buy Now

</a>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>