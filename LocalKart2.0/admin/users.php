<?php

include 'auth.php';
include '../includes/db.php';

$result=
$conn->query(
"SELECT * FROM users"
);

?>

<!DOCTYPE html>

<html>

<head>

<title>
Manage Users
</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>
Manage Users
</h2>

<table class="table">

<tr>

<th>Name</th>

<th>Email</th>

<th>Role</th>

<th>Status</th>

<th>Action</th>

</tr>

<?php

while(
$user=
$result->fetch_assoc()
)
{
?>

<tr>

<td>
<?php echo $user['fullname']; ?>
</td>

<td>
<?php echo $user['email']; ?>
</td>

<td>
<?php echo $user['role']; ?>
</td>

<td>
<?php echo $user['status']; ?>
</td>

<td>

<a
href="ban.php?id=<?php echo $user['user_id']; ?>"
class="btn btn-warning">

Ban

</a>

<a
href="delete_user.php?id=<?php echo $user['user_id']; ?>"
class="btn btn-danger">

Delete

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