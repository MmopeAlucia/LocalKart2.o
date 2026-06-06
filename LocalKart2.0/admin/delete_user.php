<?php

include 'auth.php';
include '../includes/db.php';

$id=$_GET['id'];

$conn->query(

"DELETE FROM users

WHERE user_id='$id'"
);

header(
"Location:users.php"
);