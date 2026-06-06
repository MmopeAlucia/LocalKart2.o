<?php

include 'auth.php';
include '../includes/db.php';

$id=$_GET['id'];

$conn->query(

"UPDATE products

SET status='approved'

WHERE product_id='$id'"
);

header(
"Location:products.php"
);