<?php

include 'includes/auth.php';
include 'includes/db.php';

$product_id =
$_GET['id'];

$buyer_id =
$_SESSION['user_id'];

$sql =
"INSERT INTO orders
(
buyer_id,
product_id
)

VALUES

(
'$buyer_id',
'$product_id'
)";

$conn->query($sql);

header(
"Location:profile.php"
);