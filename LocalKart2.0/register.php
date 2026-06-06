<?php

include 'includes/db.php';

$message = "";

if(isset($_POST['register']))
{
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$township = $_POST['township'];

$password = password_hash(
$_POST['password'],
PASSWORD_DEFAULT
);

$role = $_POST['role'];

$sql = "INSERT INTO users
(fullname,email,phone,township,password,role)

VALUES
('$fullname','$email','$phone','$township','$password','$role')";

if($conn->query($sql))
{
$message = "Registration Successful";
}
else
{
$message = "Registration Failed";
}
}
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card p-4">

<h2>Register</h2>

<p><?php echo $message; ?></p>

<form method="POST">

<input
type="text"
name="fullname"
class="form-control mb-3"
placeholder="Full Name"
required>

<input
type="email"
name="email"
class="form-control mb-3"
placeholder="Email"
required>

<input
type="text"
name="phone"
class="form-control mb-3"
placeholder="Phone Number"
required>

<input
type="text"
name="township"
class="form-control mb-3"
placeholder="Township"
required>

<input
type="password"
name="password"
class="form-control mb-3"
placeholder="Password"
required>

<select
name="role"
class="form-control mb-3">

<option value="buyer">
Buyer
</option>

<option value="seller">
Seller
</option>

</select>

<button
type="submit"
name="register"
class="btn btn-primary">

Register

</button>

</form>

</div>

</div>

</div>

</div>

<?php include 'includes/footer.php'; ?>