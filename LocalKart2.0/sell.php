<?php

include 'includes/auth.php';
include 'includes/db.php';

$message="";

if(isset($_POST['submit']))
{

$title =
$_POST['title'];

$category_id =
$_POST['category_id'];

$description =
$_POST['description'];

$condition_type =
$_POST['condition_type'];

$price =
$_POST['price'];

$seller_id =
$_SESSION['user_id'];

$photo =
$_FILES['photo']['name'];

$temp =
$_FILES['photo']['tmp_name'];

move_uploaded_file(
$temp,
"uploads/".$photo
);

$conn->query(
"INSERT INTO descriptions
(description_text)

VALUES

('$description')"
);

$description_id =
$conn->insert_id;

$sql =
"INSERT INTO products
(
seller_id,
category_id,
description_id,
status,
title,
condition_type,
price,
photo
)

VALUES

(
'$seller_id',
'$category_id',
'$description_id',
'pending',
'$title',
'$condition_type',
'$price',
'$photo'
)";

if($conn->query($sql))
{
$message =
"Product Submitted Successfully.
Awaiting Admin Approval.";
}
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container mt-5">

<div class="card p-4">

<h2>Sell Product</h2>

<p><?php echo $message; ?></p>

<form method="POST"
enctype="multipart/form-data">

<input
type="text"
name="title"
class="form-control mb-3"
placeholder="Product Title"
required>

<select
name="category_id"
class="form-control mb-3">

<?php

$result =
$conn->query(
"SELECT * FROM categories"
);

while($row =
$result->fetch_assoc())
{
?>

<option
value="<?php
echo $row['category_id'];
?>">

<?php
echo $row['category_name'];
?>

</option>

<?php
}
?>

</select>

<textarea
name="description"
class="form-control mb-3"
placeholder="Description"
required></textarea>

<select
name="condition_type"
class="form-control mb-3">

<option value="new">
New
</option>

<option value="used">
Used
</option>

</select>

<input
type="number"
name="price"
class="form-control mb-3"
placeholder="Price"
required>

<input
type="file"
name="photo"
class="form-control mb-3"
required>

<button
type="submit"
name="submit"
class="btn btn-primary">

Upload Product

</button>

</form>

</div>

</div>

<?php include 'includes/footer.php'; ?>