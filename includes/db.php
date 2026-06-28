<?php 
$host = "localhost";
$user = "root";
$pass = "";
$db = "e-commerce";

$con = new mysqli($host,$user,$pass,$db,4306);


if ($con->connect_error) {
    die("❌ Connection failed: " . $con->connect_error);
}
?>