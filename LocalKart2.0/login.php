<?php

session_start();

include 'includes/db.php';

$message="";

if(isset($_POST['login']))
{
$email = $_POST['email'];
$password = $_POST['password'];

$sql =
"SELECT * FROM users
WHERE email='$email'";

$result =
$conn->query($sql);

if($result->num_rows > 0)
{
$user =
$result->fetch_assoc();

if(password_verify(
$password,
$user['password']
))
{

$_SESSION['user_id']
=
$user['user_id'];

$_SESSION['fullname']
=
$user['fullname'];

$_SESSION['role']
=
$user['role'];

if($user['role']=="admin")
{
header(
"Location:admin/dashboard.php"
);
}

else
{
header(
"Location:index.php"
);
}
}
else
{
$message =
"Invalid Password";
}
}
else
{
$message =
"User Not Found";
}
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card p-4">

<h2>Login</h2>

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
class="btn btn-primary">

Login

</button>

</form>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>