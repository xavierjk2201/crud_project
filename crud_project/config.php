<?php
$conn = mysqli_connect("localhost", "root", "", "crud_app");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>
