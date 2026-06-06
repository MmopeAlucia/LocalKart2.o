<?php

session_start();

include '../includes/db.php';

$message="";

if(isset($_POST['login']))
{

$email=$_POST['email'];
$password=$_POST['password'];

$sql=
"SELECT * FROM users
WHERE email='$email'
AND role='admin'";

$result=
$conn->query($sql);

if($result->num_rows > 0)
{

$user=
$result->fetch_assoc();

if(password_verify(
$password,
$user['password']
))
{

$_SESSION['user_id']
=
$user['user_id'];

$_SESSION['role']
=
$user['role'];

header(
"Location:dashboard.php"
);

}
else
{
$message="Wrong Password";
}

}
else
{
$message="Admin Not Found";
}

}
?>

<!DOCTYPE html>

<html>

<head>

<title>
Admin Login
</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card p-4">

<h2>Admin Login</h2>

<p><?php echo $message; ?></p>

<form method="POST">

<input
type="email"
name="email"
class="form-control mb-3"
placeholder="Email"
required>

<input
type="password"
name="password"
class="form-control mb-3"
placeholder="Password"
required>

<button
type="submit"
name="login"
class="btn btn-dark">

Login

</button>

</form>

</div>

</div>

</div>

</div>

</body>

</html>