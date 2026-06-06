<?php

include 'includes/db.php';
include 'includes/header.php';
include 'includes/navbar.php';

?>

<div class="container mt-5">

<h2 class="section-title">

<form method="GET">

<input
type="text"
name="search"
class="form-control mb-4"
placeholder="Search Products">

</form>

Browse Products

</h2>

<div class="row">

<?php

if(isset($_GET['search']))
{

$search =
$_GET['search'];

$sql =
"SELECT *

FROM products

WHERE title
LIKE '%$search%'

AND status='approved'";

}
else
{

$sql =
"SELECT *

FROM products

WHERE status='approved'";

}

$result =
$conn->query($sql);

while(
$product =
$result->fetch_assoc()
)
{
?>

<div class="col-md-4 mb-4">

<div class="card">

<img
src="uploads/<?php
echo $product['photo'];
?>">

<div class="card-body">

<h4>

<?php
echo $product['title'];
?>

</h4>

<p>

R
<?php
echo $product['price'];
?>

</p>

<a
href="product.php?id=<?php
echo $product['product_id'];
?>"

class="btn btn-primary">

View Details

</a>

</div>

</div>

</div>

<?php
}
?>

</div>

</div>

<?php include 'includes/footer.php'; ?>