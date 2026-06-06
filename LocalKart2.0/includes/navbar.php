<?php
if(session_status() === PHP_SESSION_NONE)
{
session_start();
}
?>

<nav class="navbar navbar-expand-lg">

<div class="container">

<a class="navbar-brand"
href="index.php">

LocalKart 2.0

</a>

<button
class="navbar-toggler"
data-bs-toggle="collapse"
data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<ul class="navbar-nav ms-auto">

<li class="nav-item">
<a class="nav-link text-white"
href="index.php">
Home
</a>
</li>

<li class="nav-item">
<a class="nav-link text-white"
href="browse.php">
Browse
</a>
</li>

<li class="nav-item">
<a class="nav-link text-white"
href="sell.php">
Sell
</a>
</li>

<?php if(isset($_SESSION['user_id'])): ?>

<li class="nav-item">
<a class="nav-link text-white"
href="profile.php">
Profile
</a>
</li>

<li class="nav-item">
<a class="nav-link text-white"
href="logout.php">
Logout
</a>
</li>

<?php else: ?>

<li class="nav-item">
<a class="nav-link text-white"
href="login.php">
Login
</a>
</li>

<li class="nav-item">
<a class="nav-link text-white"
href="register.php">
Register
</a>
</li>

<?php endif; ?>

</ul>

</div>

</div>

</nav>