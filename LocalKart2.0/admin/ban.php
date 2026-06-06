<?php

include 'auth.php';
include '../includes/db.php';

$id=$_GET['id'];

$conn->query(

"UPDATE users

SET status='banned'

WHERE user_id='$id'"
);

header(
"Location:users.php"
);