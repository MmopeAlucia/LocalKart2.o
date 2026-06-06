<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "localkart2.0";

$conn = new mysqli(
$servername,
$username,
$password,
$dbname
);

if($conn->connect_error)
{
die("Connection Failed");
}
?>